<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyStructure extends Model
{
    protected $fillable = [
      'name',
      'parent_id',
    ];

    public function employees () {
      return $this->hasMany(Employee::class, 'unit_id', 'id');
    }

    public function parent() {
      return $this->belongsTo(CompanyStructure::class, 'parent_id', 'id');
    }

    public function children() {
      return $this->hasMany(CompanyStructure::class, 'parent_id', 'id');
    }
}
