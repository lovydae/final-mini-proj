<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Students extends Model
{
    protected $table = 'students';

    protected $fillable = [
        'student_name',
        'student_course',
        'year_level',
        'contact_number',
        'status'
    ];
}