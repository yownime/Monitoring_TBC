<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use App\Models\TbcCase;

class AcehTimurSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Empty the table first (works for MySQL/SQLite)
        Schema::disableForeignKeyConstraints();
        TbcCase::truncate();
        Schema::enableForeignKeyConstraints();

        $base = [
            'district' => 'Aceh Timur',
            'status' => 'active',
            'doctor_name' => 'Dr. Aceh Timur',
            'hospital_name' => 'RSUD Aceh Timur',
        ];

        $cases = [
            [ 'patient_name' => 'Hasan Basri', 'patient_id' => 'AT001', 'date_of_birth' => '1985-02-14', 'gender' => 'male', 'address' => 'Idi Rayeuk', 'subdistrict' => 'Idi Rayeuk', 'latitude' => 4.9680, 'longitude' => 97.5420, 'diagnosis_date' => '2024-01-12' ],
            [ 'patient_name' => 'Siti Aisyah', 'patient_id' => 'AT002', 'date_of_birth' => '1992-07-03', 'gender' => 'female', 'address' => 'Peureulak', 'subdistrict' => 'Peureulak', 'latitude' => 4.8483, 'longitude' => 97.5535, 'diagnosis_date' => '2024-02-18' ],
            [ 'patient_name' => 'M. Yusuf', 'patient_id' => 'AT003', 'date_of_birth' => '1978-11-20', 'gender' => 'male', 'address' => 'Rantau Selamat', 'subdistrict' => 'Rantau Selamat', 'latitude' => 4.7700, 'longitude' => 97.6500, 'diagnosis_date' => '2024-03-05' ],
            [ 'patient_name' => 'Cut Zahra', 'patient_id' => 'AT004', 'date_of_birth' => '2000-05-10', 'gender' => 'female', 'address' => 'Julok', 'subdistrict' => 'Julok', 'latitude' => 5.0350, 'longitude' => 97.3800, 'diagnosis_date' => '2024-04-22' ],
            [ 'patient_name' => 'Teuku Arif', 'patient_id' => 'AT005', 'date_of_birth' => '1988-09-09', 'gender' => 'male', 'address' => 'Nurussalam', 'subdistrict' => 'Nurussalam', 'latitude' => 5.0900, 'longitude' => 97.2200, 'diagnosis_date' => '2024-05-16' ],
            [ 'patient_name' => 'Rahmawati', 'patient_id' => 'AT006', 'date_of_birth' => '1995-01-28', 'gender' => 'female', 'address' => 'Birem Bayeun', 'subdistrict' => 'Birem Bayeun', 'latitude' => 5.1450, 'longitude' => 97.2100, 'diagnosis_date' => '2024-06-08' ],
        ];

        foreach ($cases as $c) {
            TbcCase::create(array_merge($c, $base));
        }
    }
}


