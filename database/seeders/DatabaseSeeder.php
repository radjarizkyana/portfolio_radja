<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\ProfileSetting;
use App\Models\Education;
use App\Models\Counter;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Utama Admin CMS
        User::create([
            'name' => 'Radja Rizkyana',
            'email' => 'radjarizkyana@cms.id',
            'password' => Hash::make('RadjaCMS2026!'),
        ]);

        // Default Profil Utama
        ProfileSetting::create([
            'nickname' => 'Radja',
            'full_name' => 'Radja Rizkyana',
            'headline_id' => "helo, i'm Radja",
            'headline_en' => "hello, i'm Radja",
            'roles_id' => ['Web Developer', 'UI/UX Designer', 'Media Promotion'],
            'roles_en' => ['Web Developer', 'UI/UX Designer', 'Media Promotion'],
            'cv_link' => 'https://drive.google.com/file/d/example-cv-share-link/view',
            'email' => 'radjarizkyana@example.com',
            'phone' => '+6281234567890',
            'linkedin_link' => 'https://linkedin.com/in/radjarizkyana',
            'instagram_link' => 'https://instagram.com/radjarizkyana',
            'github_link' => 'https://github.com/radjarizkyana',
            'whatsapp_number' => '6281234567890',
            'tech_skills' => ['Laravel', 'React.js', 'Figma', 'Flutter', 'MySQL', 'MongoDB'],
            'soft_skills_id' => ['Kerjasama Tim', 'Manajemen Waktu', 'Pemecahan Masalah'],
            'soft_skills_en' => ['Teamwork', 'Time Management', 'Problem Solving'],
            'about_desc_id' => 'Saya adalah seorang mahasiswa Teknologi Informasi di Telkom University dengan minat mendalam pada pengembangan full-stack dan desain interface yang berpusat pada kenyamanan pengguna.',
            'about_desc_en' => 'I am an Information Technology student at Telkom University with a deep interest in full-stack development and human-centered interface design.',
            'photo_profile' => 'default_profile.jpg',
            'photo_about' => 'default_about.jpg',
        ]);

        // Default Data Edukasi
        Education::create([
            'campus_name' => 'Telkom University',
            'major_id' => 'S1 Teknologi Informasi',
            'major_en' => 'Bachelor of Information Technology',
            'gpa' => '3.85',
            'desc_id' => 'Fokus pada pengembangan rekayasa perangkat lunak, arsitektur basis data, keamanan sistem, serta interaksi manusia-komputer.',
            'desc_en' => 'Focused on software engineering, database architecture, system security, and human-computer interaction.',
        ]);

        // Default Angka Counter
        Counter::create([
            'works_completed' => 7,
            'years_of_experience_months' => 8,
            'total_clients' => 2,
            'awards_count' => 3,
        ]);
    }
}