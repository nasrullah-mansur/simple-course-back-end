<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function students()
    {
        $students = User::where('role', 'student')
            ->with("courses")
            ->orderBy('created_at', "DESC")
            ->paginate(10);

        return response()->json([
            'status'  => "success",
            'message' => "Student retrieved cucessfully",
            'data' => $students
        ], 200);
    }
}
