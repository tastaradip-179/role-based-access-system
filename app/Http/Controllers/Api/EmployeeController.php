<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class EmployeeController extends Controller
{
    public function index()
    {
        // Only return employees
        $employees = User::where('role', 'employee')->get(['id', 'name']);
        return response()->json($employees);
    }
}
