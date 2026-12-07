<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Department;

class DepartmentController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ]);

        return Department::query()
            ->orderBy('name')
            ->paginate($validated['per_page'] ?? 15);
    }

    public function show(Department $department): Department
    {
        return $department;
    }
}
