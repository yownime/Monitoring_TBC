<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TbcCase;

class AdminController extends Controller
{
    public function management(Request $request)
    {
        $cases = TbcCase::orderBy('diagnosis_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.management', compact('cases'));
    }

    public function storeCase(Request $request)
    {
        $validated = $request->validate([
            'patient_name' => 'required|string|max:255',
            'patient_id' => 'nullable|string|max:255|unique:tbc_cases,patient_id',
            'date_of_birth' => 'required|date',
            'gender' => 'required|string|in:male,female',
            'address' => 'required|string|max:255',
            'status' => 'required|string|in:active,recovered,deceased,treatment',
            'subdistrict' => 'nullable|string|max:255',
            'district' => 'nullable|string|max:255',
            'diagnosis_date' => 'required|date',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'symptoms' => 'nullable|string',
            'treatment_notes' => 'nullable|string',
            'doctor_name' => 'nullable|string|max:255',
            'hospital_name' => 'nullable|string|max:255',
        ]);

        // Auto-generate patient_id if not provided
        if (empty($validated['patient_id'])) {
            $lastCase = TbcCase::orderBy('id', 'desc')->first();
            $lastId = $lastCase ? (int) str_replace('TBC', '', $lastCase->patient_id) : 0;
            $validated['patient_id'] = 'TBC' . str_pad($lastId + 1, 3, '0', STR_PAD_LEFT);
        }

        TbcCase::create($validated);
        return redirect()->route('admin.management')->with('success', 'Kasus berhasil ditambahkan.');
    }

    public function editCase(int $id)
    {
        $case = TbcCase::findOrFail($id);
        
        // Format dates for frontend
        $caseData = $case->toArray();
        $caseData['date_of_birth'] = $case->date_of_birth ? $case->date_of_birth->format('Y-m-d') : '';
        $caseData['diagnosis_date'] = $case->diagnosis_date ? $case->diagnosis_date->format('Y-m-d') : '';
        
        return response()->json($caseData);
    }

    public function updateCase(Request $request, int $id)
    {
        $case = TbcCase::findOrFail($id);
        $validated = $request->validate([
            'patient_name' => 'required|string|max:255',
            'patient_id' => 'nullable|string|max:255|unique:tbc_cases,patient_id,' . $id,
            'date_of_birth' => 'required|date',
            'gender' => 'required|string|in:male,female',
            'address' => 'required|string|max:255',
            'status' => 'required|string|in:active,recovered,deceased,treatment',
            'subdistrict' => 'nullable|string|max:255',
            'district' => 'nullable|string|max:255',
            'diagnosis_date' => 'required|date',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'symptoms' => 'nullable|string',
            'treatment_notes' => 'nullable|string',
            'doctor_name' => 'nullable|string|max:255',
            'hospital_name' => 'nullable|string|max:255',
        ]);
        $case->update($validated);
        return redirect()->route('admin.management')->with('success', 'Kasus berhasil diperbarui.');
    }

    public function deleteCase(int $id)
    {
        $case = TbcCase::findOrFail($id);
        $case->delete();
        return redirect()->route('admin.management')->with('success', 'Kasus berhasil dihapus.');
    }

    public function uploadCsv(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:2048'
        ]);

        $file = $request->file('csv_file');
        $csvData = array_map('str_getcsv', file($file->getPathname()));
        $header = array_shift($csvData); // Remove header row

        $imported = 0;
        $errors = [];

        foreach ($csvData as $row) {
            if (count($row) < 7) continue; // Skip incomplete rows

            try {
                // Auto-generate patient_id
                $lastCase = TbcCase::orderBy('id', 'desc')->first();
                $lastId = $lastCase ? (int) str_replace('TBC', '', $lastCase->patient_id) : 0;
                $patientId = 'TBC' . str_pad($lastId + 1, 3, '0', STR_PAD_LEFT);

                TbcCase::create([
                    'patient_name' => $row[0] ?? '',
                    'patient_id' => $patientId,
                    'date_of_birth' => $row[1] ?? '1990-01-01', // Default date if not provided
                    'gender' => in_array($row[2] ?? '', ['male', 'female']) ? $row[2] : 'male',
                    'address' => $row[3] ?? 'Alamat tidak diketahui',
                    'status' => in_array($row[4] ?? '', ['active', 'recovered', 'deceased', 'treatment']) ? $row[4] : 'active',
                    'diagnosis_date' => $row[5] ?? now(),
                    'subdistrict' => $row[6] ?? '',
                    'district' => $row[7] ?? '',
                    'latitude' => is_numeric($row[8] ?? '') ? (float)$row[8] : null,
                    'longitude' => is_numeric($row[9] ?? '') ? (float)$row[9] : null,
                ]);
                $imported++;
            } catch (\Exception $e) {
                $errors[] = "Row " . ($imported + count($errors) + 1) . ": " . $e->getMessage();
            }
        }

        $message = "Berhasil mengimpor {$imported} data kasus.";
        if (!empty($errors)) {
            $message .= " Error: " . implode(', ', array_slice($errors, 0, 5));
        }

        return redirect()->route('admin.management')->with('success', $message);
    }

    public function exportCsv()
    {
        $cases = TbcCase::orderBy('diagnosis_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        $filename = 'tbc_cases_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($cases) {
            $file = fopen('php://output', 'w');
            
            // CSV Header
            fputcsv($file, [
                'ID',
                'Nama Pasien', 
                'Status',
                'Tanggal Diagnosis',
                'Kecamatan',
                'Kabupaten/Kota',
                'Latitude',
                'Longitude',
                'Tanggal Dibuat',
                'Tanggal Diperbarui'
            ]);

            // CSV Data
            foreach ($cases as $case) {
                fputcsv($file, [
                    $case->id,
                    $case->patient_name,
                    $case->status,
                    $case->diagnosis_date ? $case->diagnosis_date->format('Y-m-d') : '',
                    $case->subdistrict,
                    $case->district,
                    $case->latitude,
                    $case->longitude,
                    $case->created_at ? $case->created_at->format('Y-m-d H:i:s') : '',
                    $case->updated_at ? $case->updated_at->format('Y-m-d H:i:s') : ''
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}


