<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\TbcCase;

class TbcCaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cases = [
            [
                'patient_name' => 'Ahmad Rizki',
                'patient_id' => 'TBC001',
                'date_of_birth' => '1985-03-15',
                'gender' => 'male',
                'address' => 'Jl. Merdeka No. 123, Lhokseumawe',
                'district' => 'Aceh Utara',
                'subdistrict' => 'Lhokseumawe',
                'latitude' => 5.1794,
                'longitude' => 97.1414,
                'diagnosis_date' => '2024-01-15',
                'status' => 'active',
                'symptoms' => 'Batuk berkepanjangan, demam, penurunan berat badan',
                'treatment_notes' => 'Sedang menjalani pengobatan tahap 1',
                'doctor_name' => 'Dr. Siti Aminah',
                'hospital_name' => 'RSUD Lhokseumawe'
            ],
            [
                'patient_name' => 'Siti Nurhaliza',
                'patient_id' => 'TBC002',
                'date_of_birth' => '1990-07-22',
                'gender' => 'female',
                'address' => 'Jl. Cut Nyak Dien No. 45, Banda Aceh',
                'district' => 'Aceh Utara',
                'subdistrict' => 'Banda Aceh',
                'latitude' => 5.2,
                'longitude' => 97.1,
                'diagnosis_date' => '2024-02-10',
                'status' => 'recovered',
                'symptoms' => 'Batuk darah, sesak napas',
                'treatment_notes' => 'Pengobatan selesai, dinyatakan sembuh',
                'doctor_name' => 'Dr. Muhammad Ali',
                'hospital_name' => 'RSUD Zainoel Abidin'
            ],
            [
                'patient_name' => 'Budi Santoso',
                'patient_id' => 'TBC003',
                'date_of_birth' => '1978-12-08',
                'gender' => 'male',
                'address' => 'Jl. Teuku Umar No. 67, Langsa',
                'district' => 'Aceh Utara',
                'subdistrict' => 'Langsa',
                'latitude' => 5.15,
                'longitude' => 97.2,
                'diagnosis_date' => '2024-03-05',
                'status' => 'treatment',
                'symptoms' => 'Batuk kronis, kelelahan',
                'treatment_notes' => 'Dalam pengobatan intensif',
                'doctor_name' => 'Dr. Fatimah Zahra',
                'hospital_name' => 'RSUD Langsa'
            ],
            [
                'patient_name' => 'Maya Sari',
                'patient_id' => 'TBC004',
                'date_of_birth' => '1995-05-18',
                'gender' => 'female',
                'address' => 'Jl. Diponegoro No. 89, Aceh Timur',
                'district' => 'Aceh Utara',
                'subdistrict' => 'Aceh Timur',
                'latitude' => 5.1,
                'longitude' => 97.0,
                'diagnosis_date' => '2024-04-12',
                'status' => 'active',
                'symptoms' => 'Demam, keringat malam',
                'treatment_notes' => 'Baru memulai pengobatan',
                'doctor_name' => 'Dr. Abdul Rahman',
                'hospital_name' => 'RSUD Idi'
            ],
            [
                'patient_name' => 'Rudi Hartono',
                'patient_id' => 'TBC005',
                'date_of_birth' => '1982-09-30',
                'gender' => 'male',
                'address' => 'Jl. Gatot Subroto No. 12, Aceh Tengah',
                'district' => 'Aceh Utara',
                'subdistrict' => 'Aceh Tengah',
                'latitude' => 5.25,
                'longitude' => 97.3,
                'diagnosis_date' => '2024-05-20',
                'status' => 'deceased',
                'symptoms' => 'Batuk darah, sesak napas parah',
                'treatment_notes' => 'Meninggal karena komplikasi',
                'doctor_name' => 'Dr. Nurul Huda',
                'hospital_name' => 'RSUD Takengon'
            ],
            [
                'patient_name' => 'Indah Permata',
                'patient_id' => 'TBC006',
                'date_of_birth' => '1988-11-14',
                'gender' => 'female',
                'address' => 'Jl. Sudirman No. 34, Perdana',
                'district' => 'Aceh Utara',
                'subdistrict' => 'Perdana',
                'latitude' => 6.2,
                'longitude' => 100.4,
                'diagnosis_date' => '2024-06-08',
                'status' => 'recovered',
                'symptoms' => 'Batuk berkepanjangan',
                'treatment_notes' => 'Pengobatan berhasil, dinyatakan sembuh',
                'doctor_name' => 'Dr. Ahmad Fauzi',
                'hospital_name' => 'RSUD Perdana'
            ],
            [
                'patient_name' => 'Eko Prasetyo',
                'patient_id' => 'TBC007',
                'date_of_birth' => '1993-02-25',
                'gender' => 'male',
                'address' => 'Jl. Pahlawan No. 56, Kangar',
                'district' => 'Aceh Utara',
                'subdistrict' => 'Kangar',
                'latitude' => 6.4,
                'longitude' => 100.2,
                'diagnosis_date' => '2024-07-15',
                'status' => 'active',
                'symptoms' => 'Demam, penurunan berat badan',
                'treatment_notes' => 'Sedang dalam pengobatan',
                'doctor_name' => 'Dr. Sari Indah',
                'hospital_name' => 'RSUD Kangar'
            ],
            [
                'patient_name' => 'Dewi Kartika',
                'patient_id' => 'TBC008',
                'date_of_birth' => '1987-08-03',
                'gender' => 'female',
                'address' => 'Jl. Veteran No. 78, Jitra',
                'district' => 'Aceh Utara',
                'subdistrict' => 'Jitra',
                'latitude' => 6.3,
                'longitude' => 100.3,
                'diagnosis_date' => '2024-08-22',
                'status' => 'treatment',
                'symptoms' => 'Batuk kronis, kelelahan',
                'treatment_notes' => 'Pengobatan intensif',
                'doctor_name' => 'Dr. Bambang Sutrisno',
                'hospital_name' => 'RSUD Jitra'
            ],
            [
                'patient_name' => 'Agus Wijaya',
                'patient_id' => 'TBC009',
                'date_of_birth' => '1975-04-17',
                'gender' => 'male',
                'address' => 'Jl. Imam Bonjol No. 90, Alor Setar',
                'district' => 'Aceh Utara',
                'subdistrict' => 'Alor Setar',
                'latitude' => 6.1,
                'longitude' => 100.4,
                'diagnosis_date' => '2024-09-10',
                'status' => 'recovered',
                'symptoms' => 'Batuk darah, sesak napas',
                'treatment_notes' => 'Pengobatan selesai, sembuh total',
                'doctor_name' => 'Dr. Lina Marlina',
                'hospital_name' => 'RSUD Alor Setar'
            ],
            [
                'patient_name' => 'Rina Sari',
                'patient_id' => 'TBC010',
                'date_of_birth' => '1991-10-28',
                'gender' => 'female',
                'address' => 'Jl. Ahmad Yani No. 23, Sungai Pe',
                'district' => 'Aceh Utara',
                'subdistrict' => 'Sungai Pe',
                'latitude' => 5.4,
                'longitude' => 100.3,
                'diagnosis_date' => '2024-10-05',
                'status' => 'active',
                'symptoms' => 'Demam, keringat malam',
                'treatment_notes' => 'Baru memulai pengobatan',
                'doctor_name' => 'Dr. Hendra Kurniawan',
                'hospital_name' => 'RSUD Sungai Pe'
            ],
            [
                'patient_name' => 'Joko Susilo',
                'patient_id' => 'TBC011',
                'date_of_birth' => '1980-06-12',
                'gender' => 'male',
                'address' => 'Jl. Thamrin No. 45, George Town',
                'district' => 'Aceh Utara',
                'subdistrict' => 'George Town',
                'latitude' => 5.4,
                'longitude' => 100.3,
                'diagnosis_date' => '2024-11-18',
                'status' => 'treatment',
                'symptoms' => 'Batuk berkepanjangan, kelelahan',
                'treatment_notes' => 'Dalam pengobatan tahap 2',
                'doctor_name' => 'Dr. Sri Wahyuni',
                'hospital_name' => 'RSUD George Town'
            ]
        ];

        foreach ($cases as $case) {
            TbcCase::create($case);
        }
    }
}