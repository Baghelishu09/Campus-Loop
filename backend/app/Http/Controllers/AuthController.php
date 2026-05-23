<?php

namespace App\Http\Controllers;

use App\Models\User;
use GuzzleHttp\Promise\Create;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function register(Request $request){

    // Validation

        $validated = $request->validate([
            'name' => 'required|string|max:50',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8|max:20',
            'mobile' => 'required|digits:10|unique:users',
            'course' => 'required|string',
            'branch' => 'required|string',
            'year' => 'required|integer|min:1|max:5',
            'gender' => 'required|in:male,female,other',
            'college_id_image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Add in Database

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'mobile' => $validated['mobile'],
            'course' => $validated['course'],
            'branch' => $validated['branch'],
            'year' => $validated['year'],
            'gender' => $validated['gender'],
            'college_id_image' => $validated['college_id_image']
        ]);
        
        return response()->json([
            'status' => true,
            'message' => 'User registered successfully',
            'data' => $user,
        ],201);
    }
}
