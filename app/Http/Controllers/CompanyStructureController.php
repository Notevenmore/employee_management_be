<?php

namespace App\Http\Controllers;

use App\Models\CompanyStructure;
use Illuminate\Http\Request;

class CompanyStructureController extends Controller
{
    public function index(Request $request) {
      try {
        $company_structure = CompanyStructure::with(['parent', 'children'])->get();

        return response()->json([
          'company_structure' => $company_structure,
          'success' => true,
          'message' => 'Berhasil mendapatkan data unit kerja',
        ]);
      } catch (\Throwable $err) {
        return response()->json([
          'error' => $err,
          'success' => false
        ]);
      }
    }

    protected function buildTree($departments, $parentId = null) {
        $tree = [];

        foreach ($departments->where('parent_id', $parentId) as $dept) {
            $children = $this->buildTree($departments, $dept->id);
            $dept->children = $children;
            $tree[] = $dept;
        }

        return $tree;
    }

    public function structure(Request $request) {
      try {
        $company_structure = CompanyStructure::all();

        $company_structure = $this->buildTree($company_structure);

        return response()->json([
          'company_structure' => $company_structure,
          'success' => true,
          'message' => 'Berhasil mendapatkan data unit kerja',
        ]);
      } catch (\Throwable $err) {
        return response()->json([
          'error' => $err,
          'success' => false
        ]);
      }
    }
}
