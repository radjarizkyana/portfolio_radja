<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tabel Konten Utama (Home & About)
        Schema::create('profile_settings', function (Blueprint $table) {
            $table->id();
            $table->string('nickname');
            $table->string('full_name');
            $table->string('headline_id');
            $table->string('headline_en');
            $table->text('roles_id'); // Disimpan dalam format JSON array/string pisah koma
            $table->text('roles_en');
            $table->string('cv_link');
            $table->string('email');
            $table->string('phone');
            $table->string('linkedin_link')->nullable();
            $table->string('instagram_link')->nullable();
            $table->string('github_link')->nullable();
            $table->string('whatsapp_number')->nullable();
            $table->text('tech_skills'); // JSON array
            $table->text('soft_skills_id'); // JSON array
            $table->text('soft_skills_en'); // JSON array
            $table->text('about_desc_id');
            $table->text('about_desc_en');
            $table->string('photo_profile');
            $table->string('photo_about');
            $table->timestamps();
        });

        // 2. Tabel Education
        Schema::create('educations', function (Blueprint $table) {
            $table->id();
            $table->string('campus_name');
            $table->string('major_id');
            $table->string('major_en');
            $table->string('gpa');
            $table->text('desc_id');
            $table->text('desc_en');
            $table->timestamps();
        });

        // 3. Tabel Aktivitas Kampus (Carousel di Section Education)
        Schema::create('campus_activities', function (Blueprint $table) {
            $table->id();
            $table->string('photo');
            $table->string('title_id');
            $table->string('title_en');
            $table->text('desc_id');
            $table->text('desc_en');
            $table->timestamps();
        });

        // 4. Tabel Counter Aktivitas
        Schema::create('counters', function (Blueprint $table) {
            $table->id();
            $table->integer('works_completed')->default(0);
            $table->integer('years_of_experience_months')->default(0);
            $table->integer('total_clients')->default(0);
            $table->integer('awards_count')->default(0);
            $table->timestamps();
        });

        // 5. Tabel Projects & Work Experiences
        Schema::create('experiences', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['project', 'work']);
            $table->string('photo');
            $table->string('title_id');
            $table->string('title_en');
            $table->text('desc_id');
            $table->text('desc_en');
            $table->string('project_link')->nullable(); // Khusus tipe project
            $table->timestamps();
        });

        // 6. Tabel Achievements
        Schema::create('achievements', function (Blueprint $table) {
            $table->id();
            $table->string('photo');
            $table->string('title_id');
            $table->string('title_en');
            $table->text('desc_id');
            $table->text('desc_en');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('achievements');
        Schema::dropIfExists('experiences');
        Schema::dropIfExists('counters');
        Schema::dropIfExists('campus_activities');
        Schema::dropIfExists('educations');
        Schema::dropIfExists('profile_settings');
    }
};