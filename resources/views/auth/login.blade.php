<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - TBC Monitor</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        * { font-family: 'Inter', sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .card-hover { transition: all 0.3s ease; }
        .card-hover:hover { transform: translateY(-3px); box-shadow: 0 12px 24px rgba(0,0,0,0.08); }
    </style>
    </head>
<body class="bg-gray-50 min-h-screen">
    <!-- Navigation -->
    <nav class="gradient-bg shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <h1 class="text-2xl font-bold text-white">
                            <i class="fas fa-chart-line mr-2"></i>TBC Monitor
                        </h1>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="/dashboard" class="text-white hover:text-gray-200 transition-colors">
                        <i class="fas fa-chart-bar mr-1"></i> Dashboard
                    </a>
                    <a href="/admin" class="text-white hover:text-gray-200 transition-colors">
                        <i class="fas fa-cog mr-1"></i> Manajemen Data
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Login Section -->
    <section class="py-16 relative overflow-hidden">
        <!-- Decorative blobs -->
        <div class="pointer-events-none absolute inset-0 -z-10">
            <div class="absolute -top-24 -left-24 w-72 h-72 rounded-full blur-3xl opacity-20"
                 style="background: radial-gradient(closest-side, #667eea, transparent)"></div>
            <div class="absolute -bottom-24 -right-24 w-80 h-80 rounded-full blur-3xl opacity-20"
                 style="background: radial-gradient(closest-side, #764ba2, transparent)"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Card with gradient ring and subtle glow -->
            <div class="max-w-md mx-auto p-[2px] rounded-3xl"
                 style="background: linear-gradient(135deg, rgba(102,126,234,0.6), rgba(118,75,162,0.6)); box-shadow: 0 20px 60px rgba(102,126,234,0.15), 0 12px 30px rgba(118,75,162,0.12);">
                <div class="bg-white rounded-3xl p-8 sm:p-10 card-hover relative overflow-hidden">
                    <!-- Accent corner -->
                    <div class="absolute -top-10 -right-10 w-32 h-32 rounded-full opacity-10"
                         style="background: radial-gradient(closest-side, #667eea, transparent)"></div>

                    <div class="text-center mb-7">
                        <div class="mx-auto w-12 h-12 rounded-xl flex items-center justify-center text-white mb-4"
                             style="background: linear-gradient(135deg, #667eea, #764ba2); box-shadow: 0 8px 20px rgba(118,75,162,0.35);">
                            <i class="fas fa-lock"></i>
                        </div>
                        <h2 class="text-2xl font-extrabold text-gray-900 tracking-tight">Masuk ke Akun Anda</h2>
                        <p class="text-gray-500 mt-1">Kelola data TBC dengan aman</p>
                    </div>

                    @if ($errors->any())
                        <div class="mb-5 p-3 bg-red-50 text-red-700 rounded-lg border border-red-100">
                            <ul class="list-disc list-inside text-sm">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.attempt') }}" class="space-y-5">
                        @csrf
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Email</label>
                            <div class="relative mt-1">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                                    <i class="fas fa-envelope"></i>
                                </span>
                                <input type="email" name="email" value="{{ old('email') }}" required
                                       class="w-full border border-gray-300 rounded-lg pl-10 pr-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                       placeholder="you@example.com">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Password</label>
                            <div class="relative mt-1">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                                    <i class="fas fa-lock"></i>
                                </span>
                                <input id="password" type="password" name="password" required
                                       class="w-full border border-gray-300 rounded-lg pl-10 pr-10 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                       placeholder="••••••••">
                                <button type="button" aria-label="toggle password" onclick="togglePw()"
                                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                                    <i id="pwIcon" class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit"
                                class="w-full text-white py-2.5 rounded-lg transition-colors font-semibold"
                                style="background: linear-gradient(135deg, #667eea, #764ba2); box-shadow: 0 10px 24px rgba(118,75,162,0.35);">
                            Masuk
                        </button>
                    </form>

                    <!-- <p class="text-center text-sm text-gray-600 mt-6">
                        Belum punya akun?
                        <a href="{{ route('register') }}" class="text-blue-600 hover:underline font-medium">Daftar</a>
                    </p> -->
                </div>
            </div>
        </div>

        <script>
            function togglePw() {
                const input = document.getElementById('password');
                const icon = document.getElementById('pwIcon');
                const isPassword = input.type === 'password';
                input.type = isPassword ? 'text' : 'password';
                icon.classList.toggle('fa-eye');
                icon.classList.toggle('fa-eye-slash');
            }
        </script>
    </section>
</body>
</html>


