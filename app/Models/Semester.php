<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Semester extends Model
{
    protected $fillable = ['semester_name', 'semester_number'];

    function Details()
    {
        return $this->hasMany(SemesterDetail::class, 'semester_id');
    }

    function program()
    {
        return $this->belongsTo(Program::class, 'program_id');
    }

    function batch()
    {
        return $this->belongsTo(Batch::class, 'batch_id');
    }

    function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    function students()
    {
        return $this->hasMany(Student::class, 'semester_id');
    }
    function courses()
    {
        return $this->hasMany(Course::class, 'semester_id');
    }


}