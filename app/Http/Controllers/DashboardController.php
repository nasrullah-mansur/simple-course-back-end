<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enroll;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $student = User::where('role', "student")->count();
        $course = Course::count();
        $enroll = Enroll::count();

        return response()->json([
            'status'  => "success",
            'message' => "Course retrieved cucessfully",
            'data' => [
                "student" => $student,
                "course" => $course,
                "enroll" => $enroll,
            ]
        ], 200);
    }
}
