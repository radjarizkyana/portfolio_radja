<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    use HasFactory;

    protected $fillable = [
        'type', 'photo', 'title_id', 'title_en', 'desc_id', 'desc_en', 'project_link'
    ];
}