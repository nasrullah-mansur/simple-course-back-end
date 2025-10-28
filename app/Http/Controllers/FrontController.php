<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enroll;
use Illuminate\Http\Request;

class FrontController extends Controller
{
    public function index()
    {

        // This is not good solution I have to make it multiple for login user and public user; But time is short 😒
        $courses = Course::orderBy("created_at", "DESC")
            ->with('students')
            ->paginate(5);


        return response()->json([
            'status'  => "success",
            'message' => "Course retrieved cucessfully",
            'data' => $courses
        ], 200);
    }

    public function course_view($id)
    {

        $course = Course::where('id', $id)->first();
        if (!$course) {
            return response()->json([
                'status'  => "error",
                'message' => "Course not found",
            ], 404);
        }

        return response()->json([
            'status'  => "success",
            'message' => "Course retrieved cucessfully",
            'data' => $course,
        ], 200);
    }
}
