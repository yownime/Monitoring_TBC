#!/usr/bin/env python3
import argparse
import json
import math
import os
import sys
from typing import List, Dict, Any
import warnings

# Reduce TensorFlow verbosity and oneDNN noise as a fallback from inside script
os.environ.setdefault('TF_CPP_MIN_LOG_LEVEL', '2')
os.environ.setdefault('TF_ENABLE_ONEDNN_OPTS', '0')
# Suppress the specific Keras Sequential input_shape warning
warnings.filterwarnings('ignore', category=UserWarning, module='keras')


def _safe_ints(values: List[float]) -> List[int]:
    out = []
    for v in values:
        if v is None or not math.isfinite(v):
            v = 0.0
        out.append(max(0, int(round(v))))
    return out


def forecast_linear(counts: List[int], horizon: int) -> List[int]:
    n = len(counts)
    if n == 0:
        return [0] * horizon
    sum_x = sum(range(n))
    sum_y = float(sum(counts))
    sum_xx = sum(i * i for i in range(n))
    sum_xy = sum(i * float(y) for i, y in enumerate(counts))
    den = n * sum_xx - sum_x * sum_x
    if den == 0:
        slope = 0.0
        intercept = sum_y / n
    else:
        slope = (n * sum_xy - sum_x * sum_y) / den
        intercept = (sum_y - slope * sum_x) / n
    preds = []
    for i in range(horizon):
        x = n + i
        yhat = intercept + slope * x
        if not math.isfinite(yhat):
            yhat = 0.0
        preds.append(yhat)
    return _safe_ints(preds)


def try_import_xgb():
    try:
        import xgboost  # noqa: F401
        return True
    except Exception:
        return False


def try_import_tf():
    try:
        import tensorflow  # noqa: F401
        return True
    except Exception:
        return False


def forecast_xgboost(counts: List[int], horizon: int, estimators: int = 200, lag: int = 12) -> List[int]:
    available = try_import_xgb()
    if not available:
        raise RuntimeError('xgboost_not_available')

    import numpy as np
    from xgboost import XGBRegressor

    y = np.array(counts, dtype=float)
    n = len(y)
    if n < 3:
        return forecast_linear(counts, horizon)

    # Build lag features
    max_lag = max(2, min(int(lag) if lag else 12, n - 1))
    X = []
    t = []
    for i in range(max_lag, n):
        X.append(y[i - max_lag:i])
        t.append(y[i])
    X = np.array(X)
    t = np.array(t)

    model = XGBRegressor(
        n_estimators=int(estimators) if estimators else 200,
        max_depth=3,
        learning_rate=0.1,
        subsample=0.9,
        colsample_bytree=0.9,
        objective='reg:squarederror',
        n_jobs=1,
        random_state=42,
        verbosity=0,
    )
    model.fit(X, t)

    window = y[-max_lag:].copy()
    preds = []
    for _ in range(horizon):
        x_in = window.reshape(1, -1)
        yhat = float(model.predict(x_in)[0])
        if not math.isfinite(yhat):
            yhat = 0.0
        preds.append(yhat)
        # roll window
        window = np.roll(window, -1)
        window[-1] = yhat
    return _safe_ints(preds)


def forecast_lstm(counts: List[int], horizon: int, epochs: int = 20, lag: int = 12) -> List[int]:
    available = try_import_tf()
    if not available:
        raise RuntimeError('tensorflow_not_available')

    import numpy as np
    import tensorflow as tf
    from tensorflow.keras.models import Sequential
    from tensorflow.keras.layers import Input, LSTM, Dense
    from tensorflow.keras.callbacks import EarlyStopping

    y = np.array(counts, dtype=float)
    n = len(y)
    if n < 6:
        return forecast_linear(counts, horizon)

    # Normalize
    eps = 1e-8
    mean = float(np.mean(y))
    std = float(np.std(y)) + eps
    yn = (y - mean) / std

    # Build sequences
    win = max(4, min(int(lag) if lag else 12, n - 1))
    X = []
    t = []
    for i in range(win, n):
        X.append(yn[i - win:i])
        t.append(yn[i])
    X = np.array(X)[..., None]
    t = np.array(t)

    model = Sequential([
        Input(shape=(win, 1)),
        LSTM(24),
        Dense(1)
    ])
    model.compile(optimizer='adam', loss='mse')
    cb = [EarlyStopping(monitor='loss', patience=3, restore_best_weights=True)]
    # Keep epochs small for speed; adjust if needed
    model.fit(X, t, epochs=int(epochs) if epochs else 50, batch_size=8, verbose=0, callbacks=cb)

    # Recursive forecast
    window = yn[-win:].copy()
    preds = []
    for _ in range(horizon):
        x_in = window.reshape(1, win, 1)
        yhat_n = float(model.predict(x_in, verbose=0)[0][0])
        yhat = yhat_n * std + mean
        if not math.isfinite(yhat):
            yhat = 0.0
        preds.append(yhat)
        window = np.roll(window, -1)
        window[-1] = yhat_n
    return _safe_ints(preds)


def main() -> int:
    parser = argparse.ArgumentParser()
    parser.add_argument('--input', required=True, help='Path to input JSON file')
    args = parser.parse_args()

    try:
        # Accept UTF-8 with or without BOM
        with open(args.input, 'r', encoding='utf-8-sig') as f:
            payload = json.load(f)
    except Exception as e:
        print(json.dumps({'ok': False, 'error': f'failed_to_read_input: {e}'}))
        return 1

    model = payload.get('model', 'linear')
    counts = payload.get('counts', [])
    horizon = int(payload.get('horizon', 6))
    # Optional tuning params
    lag = int(payload.get('lag', 0) or 0)
    epochs = int(payload.get('epochs', 0) or 0)
    estimators = int(payload.get('estimators', 0) or 0)

    try:
        if model == 'xgboost':
            preds = forecast_xgboost(counts, horizon, estimators=estimators, lag=lag)
            used = 'xgboost'
        elif model == 'lstm':
            preds = forecast_lstm(counts, horizon, epochs=epochs, lag=lag)
            used = 'lstm'
        else:
            preds = forecast_linear(counts, horizon)
            used = 'linear'
        result: Dict[str, Any] = {
            'ok': True,
            'model_used': used,
            'forecast_counts': preds,
        }
        print(json.dumps(result))
        return 0
    except RuntimeError as e:
        # Known unavailable cases
        print(json.dumps({'ok': False, 'error': str(e)}))
        return 0
    except Exception as e:
        print(json.dumps({'ok': False, 'error': f'exception: {e}'}))
        return 1


if __name__ == '__main__':
    sys.exit(main())


