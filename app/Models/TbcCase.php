<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TbcCase extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_name',
        'patient_id',
        'date_of_birth',
        'gender',
        'address',
        'district',
        'subdistrict',
        'latitude',
        'longitude',
        'diagnosis_date',
        'status',
        'symptoms',
        'treatment_notes',
        'doctor_name',
        'hospital_name'
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'diagnosis_date' => 'date',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8'
    ];

    // Scope untuk filter berdasarkan status
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeRecovered($query)
    {
        return $query->where('status', 'recovered');
    }

    public function scopeDeceased($query)
    {
        return $query->where('status', 'deceased');
    }

    // Accessor untuk status dalam bahasa Indonesia
    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'active' => 'Aktif',
            'recovered' => 'Sembuh',
            'deceased' => 'Meninggal',
            'treatment' => 'Dalam Pengobatan',
            default => 'Tidak Diketahui'
        };
    }

    // Accessor untuk gender dalam bahasa Indonesia
    public function getGenderLabelAttribute()
    {
        return $this->gender === 'male' ? 'Laki-laki' : 'Perempuan';
    }
}
