<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeePosition extends Model
{
    protected $fillable = [
      'employee_id',
      'level',
      'workplace'
    ];

    public function employee() {
      return $this->belongsTo(Employee::class, 'employee_id', 'id');
    }
}
