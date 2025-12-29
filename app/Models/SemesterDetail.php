<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class SemesterDetail extends Model
{
    protected $fillable = [
        'semester_id',
        'course_code',
    ];

    public function semester()
    {
        return $this->belongsTo(Semester::class, 'semester_id');
    }
}
