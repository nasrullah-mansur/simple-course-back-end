<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enroll;
use App\Models\User;
use Illuminate\Http\Request;

class EnrollController extends Controller
{
    public function my_courses(Request $request)
    {
        $user = User::where('id', $request->user()->id)->with('courses')->first();

        return response()->json([
            "status" => "success",
            "message" => "Data retrieved successfully",
            "data" => $user
        ], 200);
    }

    public function enroll(Request $request, $course_id)
    {
        $course = Course::where('id', $course_id)->first();

        if (!$course) {
            return response()->json([
                'status'  => "error",
                'message' => "Course not found",
            ], 404);
        }

        $enroll_check = Enroll::where("user_id", $request->user()->id)->where("course_id", $course->id)->first();

        if ($enroll_check) {
            return response()->json([
                'status'  => "error",
                'message' => "You have already enrolled",
            ], 401);
        }

        $enroll = new Enroll();
        $enroll->course_id = $course_id;
        $enroll->user_id = $request->user()->id;

        $enroll->save();

        return response()->json([
            "status" => "success",
            "message" => "You have successfully enrolled"
        ], 201);
    }
}
