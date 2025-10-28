<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CourseController extends Controller
{

    public function create(Request $request)
    {
        $validation = Validator::make($request->all(), [
            "title" => "required",
            "image" => "required",
            "details" => "required"
        ]);

        if ($validation->fails()) {
            return response()->json([
                'status'  => "error",
                'message' => "form validation error",
                'errors'  => $validation->errors(),
            ], 422);
        }

        $course = new Course();
        $course->title = $request->title;
        $course->slug = Str::slug($request->title);
        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images/course/'), $imageName);

            $course->image = 'images/course/' . $imageName;
        }
        $course->details = $request->details;
        $course->save();

        return response()->json([
            "status" => "success",
            "message" => "Course added successfully"
        ], 201);
    }

    public function update(Request $request, $id)
    {

        $validation = Validator::make($request->all(), [
            "title" => "required",
            "image" => "required",
            "details" => "required"
        ]);

        if ($validation->fails()) {
            return response()->json([
                'status'  => "error",
                'message' => "form validation error",
                'errors'  => $validation->errors(),
            ], 422);
        }

        $course = Course::where('id', $id)->first();

        if (!$course) {
            return response()->json([
                'status'  => "error",
                'message' => "Course not found",
            ], 404);
        }
        $course->title = $request->title;
        $course->slug = Str::slug($request->title);
        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images/course/'), $imageName);

            $course->image = 'images/course/' . $imageName;
        }
        $course->details = $request->details;
        $course->save();

        return response()->json([
            "status" => "success",
            "message" => "Course updated successfully"
        ], 201);
    }

    public function delete($id)
    {
        $course = Course::where('id', $id)->first();
        if (!$course) {
            return response()->json([
                'status'  => "error",
                'message' => "Course not found",
            ], 404);
        }

        if ($course->image && file_exists(public_path($course->image))) {
            unlink(public_path($course->image));
        }

        $course->delete();

        return response()->json([
            'status'  => "success",
            'message' => "Course removed cucessfully",
        ], 201);
    }
}
