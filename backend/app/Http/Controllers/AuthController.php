<?php

namespace App\Http\Controllers;

use App\Mail\sendEmail;
use App\Models\Token;
use App\Models\User;
use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request)
    {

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
        ], 201);
    }

    public function login(Request $request)
    {
        // Validation 

        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', '=', $validated['email'])->first();
        // return response()->json($user);
        if (!($user)) {
            return response()->json([
                'status' => false,
                'message' => "Invalid email or password",
            ], 404);
        }
        // $user = $user[0];
        if (!(Hash::check($validated['password'], $user->password))) {
            return response()->json([
                'status' => false,
                'message' => "Invalid email or password",
            ], 401);
        }
        $_SESSION['user_id'] = $user->id;
        return response()->json([
            'status' => true,
            'message' => "User Logged in Successfully",
            'data' => $_SESSION['user_id'],
        ], 200);
    }

    public function forgetPassword(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
        ]);

        $user = User::where('email', '=', $validated['email'])->first();

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found',
            ], 404);
        }

        $token = bin2hex(random_bytes(32));
        $hashedToken = hash('sha256', $token);

        Token::where('email', '=', $validated['email'])->delete();

        Token::create([
            'email' => $validated['email'],
            'token' => $hashedToken,
            'expires_at' => now()->addMinutes(10),
        ]);

        $resetLink = "http://localhost:8000/reset-password/$token";

        Mail::to($validated['email'])->send(
            new sendEmail($resetLink, "Password Reset Link")
        );
        return response()->json([
            'status' => true,
            'message' => 'A password reset link has been sent to email',
            'data' => $resetLink,
        ], 200);
    }
    public function resetPassword(Request $request, $token)
    {
        $validated = $request->validate([
            'password' => 'required|min:6|confirmed',
        ]);
        $hash = hash('sha256',$token);
        $currTime = now();
        // $isValidToken = DB::select("SELECT email FROM password_reset_token WHERE token=? AND expires_at>?",[$hash,$currTime]);
        $isValidToken = Token::where('token','=',$hash)->where('expires_at','>',now())->first();
        if(!$isValidToken){
            return response()->json([
                'status' => false,
                'message' => "Invalid Token"
            ]);
        }
        $userEmail = $isValidToken->email;
        // $updatePassword = DB::update("UPDATE users SET password=?,updated_at=? WHERE email=?",[$validated['password'],now(),$userEmail]);

        $updatePassword = User::where('email','=',$userEmail)->update([
            'password' => $validated['password'],
            'updated_at' => now(),
        ]);

        if(!$updatePassword){
            return response()->json([
                'status' => false,
                'message' => "Password cannot update",
            ]);
        }

        $deleteToken = Token::where('email','=',$userEmail)->delete();

        if(!$deleteToken){
            return response()->json([
                'status' => false,
                'message' => "Token cannot delete",
            ]);
        }

        return response()->json([
            'status' => true,
            'message' => 'Password reset successfully',
        ]);
    }
}
