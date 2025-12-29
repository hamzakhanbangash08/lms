<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Batch extends Model
{

    //
    protected $table = 'batches';

    protected $fillable = [
        'batch_name',
        'session_year',
        'department_id',
        'program_id',
    ];

    function program()
    {
        return $this->belongsTo('App\Models\Program');
    }
}
