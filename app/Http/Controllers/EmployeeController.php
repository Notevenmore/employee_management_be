<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Models\Employee;
use App\Models\EmployeePosition;
use App\Models\EmployeePhotos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EmployeeController extends Controller
{
    public function index(Request $request) {
      try {
        $search = $request->input('search');
        $filter = $request->input('filter');

        $query = Employee::with(['unit', 'employeePosition', 'employeePhoto']);

        if($filter) {
          [$based, $value] = explode(',', $filter);

          $query->where($based, $value);
        }

        if($search) {
          $query->where('name', 'like', '%'.$search.'%')
            ->orWhere('nip', 'like', '%'.$search.'%');
        }

        $employee = $query->paginate(5);

        return response()->json([
          'employee' => $employee,
          'success' => true,
          'message' => 'Berhasil mendapatkan data pegawai',
        ]);
      } catch (\Throwable $err) {
        return response()->json([
          'error' => $err,
          'success' => false
        ]);
      }
    }

    public function store(StoreEmployeeRequest $request) {
      try {
        $data = $request->validated();

        $employee = Employee::create($data);

        $employeePosition = EmployeePosition::create([
          'employee_id' => $employee->id,
          'level' => $data['level'],
          'workplace' => $data['workplace']
        ]);

        $photo = null;
        if($request->hasFile('file')) {
          $file = $request->file('file');
          $filename = $employee->id . '_' . time() . '.' . $file->getClientOriginalExtension();

          $file->storeAs('employees', $filename, 'public');

          $photo = EmployeePhotos::create([
            'employee_id' => $employee->id,
            'filename' => $filename
          ]);
        }

        return response()->json([
          'employee' => $employee,
          'employeePosition' => $employeePosition,
          'photo' => $photo,
          'success' => true,
          'message' => 'Berhasil menyimpan data pegawai',
        ]);
      } catch (\Throwable $err) {
        return response()->json([
          'error' => $err,
          'success' => false
        ]);
      }
    }

    public function show(Request $request, $id) {
      try {

        $employee = Employee::with(['unit', 'employeePosition', 'employeePhoto'])->where('id', $id)->first();

        return response()->json([
          'employee' => $employee,
          'success' => true,
          'message' => 'Berhasil mendapatkan data pegawai',
        ]);
      } catch (\Throwable $err) {
        return response()->json([
          'error' => $err,
          'success' => false
        ]);
      }
    }

    public function update(UpdateEmployeeRequest $request, Employee $employee) {
      try {
        $data = $request->validated();

        $employee->update($data);
        $employee->refresh();

        $employeePosition = EmployeePosition::where('employee_id', $employee->id)->update([
          'level' => $data['level'],
          'workplace' => $data['workplace']
        ]);

        $photo = null;
        if(!$request->input('filename') || $request->input('filename') == '') {
          if($employee->employeePhoto) {
              Storage::disk('public')->delete('employees/' . $employee->employeePhoto->filename);
              $employee->employeePhoto->delete();
          }
        }

        if($request->hasFile('file')) {
          if ($employee->employeePhoto) {
            Storage::disk('public')->delete('employees/' . $employee->employeePhoto->filename);
            $employee->employeePhoto->delete();
          }

          $file = $request->file('file');
          $filename = $employee->id . '_' . time() . '.' . $file->getClientOriginalExtension();
          $file->storeAs('employees', $filename, 'public');

          $photo = EmployeePhotos::create([
            'employee_id' => $employee->id,
            'filename' => $filename
          ]);
        }

        return response()->json([
          'employee' => $employee,
          'employeePosition' => $employeePosition,
          'photo' => $photo,
          'success' => true,
          'message' => 'Berhasil menyimpan data pegawai',
        ]);
      } catch (\Throwable $err) {
        return response()->json([
          'error' => $err,
          'success' => false
        ]);
      } 
    }

    public function destroy(Request $request, Employee $employee) {
      try {
        if($employee->employeePosition) {
            $employee->employeePosition->delete();
        }

        if($employee->employeePhoto) {
            Storage::disk('public')->delete('employees/' . $employee->employeePhoto->filename);
            $employee->employeePhoto->delete();
        }
        $employee->delete();
        return response()->json([
          'success' => true,
          'message' => 'Berhasil menghapus data pegawai',
        ]);
      } catch (\Throwable $err) {
        return response()->json([
          'error' => $err,
          'success' => false
        ]);
      }
    }
}
