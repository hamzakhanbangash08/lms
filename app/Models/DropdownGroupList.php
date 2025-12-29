<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DropdownGroupList extends Model
{
    protected $table = 'dropdown_group_list';
    
    protected $fillable = ['dropdown_group_id', 'name', 'value'];

    public function dropdownGroup()
    {
        return $this->belongsTo(DropdownGroup::class);
    }
}