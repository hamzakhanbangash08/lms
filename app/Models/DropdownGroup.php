<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DropdownGroup extends Model
{
    protected $table = 'dropdown_groups';
    
    protected $fillable = ['name'];

    public function dropdownGroupLists()
    {
        return $this->hasMany(DropdownGroupList::class);
    }
}