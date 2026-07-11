<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    use HasFactory;

    // Tambahkan baris ini agar Laravel membaca tabel yang tepat
    protected $table = 'educations';

    protected $fillable = [
        'campus_name', 'major_id', 'major_en', 'gpa', 'desc_id', 'desc_en'
    ];
}