<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationHistory extends Model
{
    protected $fillable = [
        'lecturer_id',
        'degree_level',
        'major',
        'university',
        'graduation_year',
    ];

    public function lecturer()
    {
        return $this->belongsTo(Lecturer::class);
    }
}
