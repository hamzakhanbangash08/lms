<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    //
    protected $table = 'programs';

    protected $fillable = [
        'program_title',
        'duration',
        'department_id',
    ];


    function department()
    {
        return $this->hasMany(Department::class, 'program_id');
    }

    function batch()
    {
        return $this->hasMany(Batch::class, 'program_id');
    }
}
