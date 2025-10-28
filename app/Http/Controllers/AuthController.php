<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{

    public function login_view()
    {
        return response()->json([
            "status" => "error",
            "message" => "Please login",
        ], 200);
    }

    public function register(Request $request)
    {
        $validation = Validator::make($request->all(), [
            "name" => "required",
            "email" => "required|email|unique:users",
            "password" => "required|min:3|confirmed",
        ]);

        if ($validation->fails()) {
            return response()->json([
                'status'  => "error",
                'message' => "form validation error",
                'errors'  => $validation->errors(),
            ], 422);
        }

        $user = User::create([
            "name" => $request->name,
            "email" => $request->email,
            "password" => $request->password,
        ]);

        return response()->json([
            "status" => "success",
            "message" => "User registered successfully"
        ], 201);
    }

    public function login(Request $request)
    {
        $validation = Validator::make($request->all(), [
            "email" => "required|email",
            "password" => "required|min:3",
        ]);

        if ($validation->fails()) {
            return response()->json([
                'status'  => "error",
                'message' => "form validation error",
                'errors'  => $validation->errors(),
            ], 422);
        }

        if (!Auth::attempt($request->only("email", "password"))) {
            return response()->json([
                'status'  => "error",
                'message' => "Unauthorized",
            ], 401);
        }

        $user = User::where("email", $request->email)->firstOrFail();

        $token = $user->createToken("auth_token")->plainTextToken;

        return response()->json([
            "status" => "success",
            "message" => "User logged in successfully",
            "token" => $token,
            "role" => $user->role,
        ], 200);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            "status" => "success",
            "message" => "User logged out successfully",
        ], 200);
    }

    public function me(Request $request)
    {
        return response()->json([
            "status" => "success",
            "message" => "User is logged in",
            "user" => $request->user()
        ], 200);
    }
}
