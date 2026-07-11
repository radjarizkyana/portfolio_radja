<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CampusActivity extends Model
{
    use HasFactory;

    protected $table = 'campus_activities'; 
    
    protected $fillable = [
        'photo', 'title_id', 'title_en', 'desc_id', 'desc_en'
    ];
}