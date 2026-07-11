<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfileSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'nickname', 'full_name', 'headline_id', 'headline_en', 'roles_id', 'roles_en',
        'cv_link', 'email', 'phone', 'linkedin_link', 'instagram_link', 'github_link',
        'whatsapp_number', 'tech_skills', 'soft_skills_id', 'soft_skills_en',
        'about_desc_id', 'about_desc_en', 'photo_profile', 'photo_about'
    ];

    protected $casts = [
        'roles_id' => 'array',
        'roles_en' => 'array',
        'tech_skills' => 'array',
        'soft_skills_id' => 'array',
        'soft_skills_en' => 'array',
    ];
}