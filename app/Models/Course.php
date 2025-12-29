<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'course_name',
        'course_code', 
        'credit_hours',
        'minimum_contact_hours',
        'program_id',
        'department_id',
        'semester_id',
        'batch_id',
        'instructor_dropdown_id',
        'course_description',
        'is_optional',
        'course_options',
        'status'
    ];

    protected $casts = [
        'is_optional' => 'boolean',
        'course_options' => 'array'
    ];

    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function semester()
    {
        return $this->belongsTo(Semester::class);
    }

    public function batch()
    {
        return $this->belongsTo(Batch::class);
    }

    public function instructor()
    {
        return $this->belongsTo(DropdownGroupList::class, 'instructor_dropdown_id');
    }
}
