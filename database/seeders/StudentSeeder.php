<?php

namespace Database\Seeders;

use App\Models\Extracurricular;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'stud@gmail.com'],
            [
                'name' => 'Ahmad Siswa',
                'role' => 'student',
                'password' => Hash::make('stud123'),
            ]
        );

        $basket = Extracurricular::where('name', 'Basket')->first();

        Student::firstOrCreate(
            ['user_id' => $user->id],
            [
                'nis' => '10245001',
                'full_name' => 'Ahmad Siswa',
                'grade_class' => 'XI RPL 1',
                'gender' => 'L',
                'phone_number' => '081234567890',
                'extracurricular_id' => $basket ? $basket->id : null,
                'registration_status' => 'accepted',
                'registered_at' => now(),
            ]
        );
    }
}
