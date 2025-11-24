<?php

namespace Database\Seeders;

use App\Models\Doctor;
use Illuminate\Database\Seeder;

class DoctorSeeder extends Seeder
{
    public function run(): void
    {
        $doctors = [
            [
                'name' => 'Dr. Vania Angela',
                'specialization' => 'Dokter Umum - Spesialis TBC',
                'experience_years' => 11,
                'satisfaction_rate' => 99,
                'consultation_fee' => 95000,
                'bio' => 'Dokter dengan pengalaman luas dalam penanganan TBC dan penyakit paru',
                'is_active' => true,
            ],
            [
                'name' => 'Dr. Winny Budiharto',
                'specialization' => 'Dokter Umum - Spesialis TBC',
                'experience_years' => 16,
                'satisfaction_rate' => 97,
                'consultation_fee' => 65000,
                'bio' => 'Spesialis dalam pengobatan TBC dan konseling pasien',
                'is_active' => true,
            ],
            [
                'name' => 'Dr. Muhammad Ikhsan Chan',
                'specialization' => 'Dokter Umum - Spesialis TBC',
                'experience_years' => 7,
                'satisfaction_rate' => 98,
                'consultation_fee' => 45000,
                'bio' => 'Ahli dalam diagnosis dan pengobatan TBC',
                'is_active' => true,
            ],
            [
                'name' => 'Dr. H.M. Herpian Nugrahadil',
                'specialization' => 'Dokter Umum - Spesialis TBC',
                'experience_years' => 3,
                'satisfaction_rate' => 87,
                'consultation_fee' => 25000,
                'bio' => 'Dokter muda yang berpengalaman dalam penanganan TBC',
                'is_active' => true,
            ],
            [
                'name' => 'Dr. Indah Febrina Pratiwi',
                'specialization' => 'Dokter Umum - Spesialis TBC',
                'experience_years' => 5,
                'satisfaction_rate' => 95,
                'consultation_fee' => 35000,
                'bio' => 'Spesialis TBC dengan fokus pada edukasi dan pencegahan',
                'is_active' => true,
            ],
            [
                'name' => 'Dr. Hartika Prasetia Sari',
                'specialization' => 'Dokter Umum - Spesialis TBC',
                'experience_years' => 6,
                'satisfaction_rate' => 82,
                'consultation_fee' => 25000,
                'bio' => 'Ahli dalam monitoring pengobatan TBC jangka panjang',
                'is_active' => true,
            ],
            [
                'name' => 'Dr. Theresia Dian',
                'specialization' => 'Dokter Umum - Spesialis TBC',
                'experience_years' => 3,
                'satisfaction_rate' => 97,
                'consultation_fee' => 25000,
                'bio' => 'Dokter berpengalaman dalam penanganan TBC pada berbagai usia',
                'is_active' => true,
            ],
            [
                'name' => 'Dr. Cintya Andriani',
                'specialization' => 'Dokter Umum - Spesialis TBC',
                'experience_years' => 8,
                'satisfaction_rate' => 96,
                'consultation_fee' => 55000,
                'bio' => 'Spesialis TBC dengan pendekatan holistik dalam pengobatan',
                'is_active' => true,
            ],
        ];

        foreach ($doctors as $doctor) {
            Doctor::create($doctor);
        }
    }
}
