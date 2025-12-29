<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\DropdownGroupList;

class Department extends Model
{
    protected $table = 'departments';
    
    protected $fillable = [
        'program_id',
        'department_name',
        'hod_id',
        'profile_picture',
        'email',
        'mobile',
        'status',
    ];

    public function faculty()
    {
        return $this->hasMany(Faculty::class, 'user_id');
    }

    public function program()
    {
        return $this->belongsTo(Program::class, 'program_id');
    }

    // Head of Department relationship
    public function headOfDepartment()
    {
        return $this->belongsTo(DropdownGroupList::class, 'hod_id');
    }
}
