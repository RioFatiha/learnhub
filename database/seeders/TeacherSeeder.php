<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TeacherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $teacher = User::firstOrCreate(
            ['email' => 'teacher@jagoanit.com'],
            [
                'name' => 'Budi Santoso, M.Kom (Guru Jagoan IT)',
                'password' => Hash::make('password'),
                'role' => 'teacher',
                'email_verified_at' => now(),
            ]
        );

        // Also ensure teacher@learnhub.com has role teacher if exists
        User::where('email', 'teacher@learnhub.com')->update(['role' => 'teacher']);

        // Update role if already exists but role is not teacher
        if ($teacher->role !== 'teacher') {
            $teacher->update(['role' => 'teacher']);
        }

        // Assign existing courses that don't have a teacher to this teacher
        Course::whereNull('teacher_id')->update(['teacher_id' => $teacher->id]);
    }
}
