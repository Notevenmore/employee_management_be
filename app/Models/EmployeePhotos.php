<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeePhotos extends Model
{
    protected $fillable = [
      'employee_id',
      'filename'
    ];

    public function employee() {
      return $this->belongsTo(Employee::class, 'employee_id', 'id');
    }
}
