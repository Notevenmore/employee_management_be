<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = [
      'nip',
      'name',
      'gender',
      'birth_place',
      'birth_date',
      'unit_id',
      'status',
      'address',
      'group',
      'eselon',
      'religion',
      'phone_number',
      'npwp'
    ];

    public function unit() {
      return $this->belongsTo(CompanyStructure::class, 'unit_id', 'id');
    }

    public function employeePosition() {
      return $this->hasOne(EmployeePosition::class, 'employee_id', 'id');
    }

    public function employeePhoto() {
      return $this->hasOne(EmployeePhotos::class, 'employee_id', 'id');
    }
}
