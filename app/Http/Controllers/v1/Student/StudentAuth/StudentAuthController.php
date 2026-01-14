<?php

namespace App\Http\Controllers\v1\Student\StudentAuth;

use App\Models\Student\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use App\Http\Resources\Student\StudentResources;

class StudentAuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $student = Student::where('email', $request->email)->first();
        if (!$student || !Hash::check($request->password, $student->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid credentials'
            ], 401);
        }
        if ($student->status_id !== 1) {
            return response()->json([
                'success' => false,
                'message' => 'Account suspended. Contact admin for help'
            ], 403);
        }

        $student->tokens()->delete();
        $token = $student->createToken('student_token')->plainTextToken;
        $student->update(['last_login' => now()]);
        return response()->json([
            'success' => true,
            'accessToken' => $token,
            'tokenType' => 'Bearer',
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email',
        ]);

        $student = DB::table('students')->where('email', $request->email)->first();

        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => 'student with this email not found.',
            ], 404);
        }

        $token = rand(100000, 999999);
        DB::table('password_reset_tokens')->updateOrInsert(
            ['id' => $student->student_id],
            [
                'token' => $token,
                'expires_at' => now()->addMinutes(5)
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'OTP token sent successfully! Expires in 5 minutes.',
        ]);
    }

    public function finishResetPassword(Request $request)
    {
        $request->validate([
            'studentId' => 'required|string',
            'token' => 'required|string|size:6',
            'newPassword' => ['required', 'string', 'min:8', 'confirmed', 'regex:/^(?=.*[A-Z])(?=.*[^A-Za-z0-9]).+$/'],
        ]);

        $token = DB::table('password_reset_tokens')->where('id', $request->studentId)
            ->where('token', $request->token)->first();

        if (!$token) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid OTP token'
            ], 400);
        }

        if (now()->greaterThan($token->expires_at)) {
            return response()->json([
                'success' => false,
                'message' => 'OTP token expired'
            ], 400);
        }

        DB::table('students')->where('student_id', $request->studentId)
            ->update(['password' => Hash::make($request->newPassword)]);
        DB::table('password_reset_tokens')->where('id', $request->studentId)->delete();
        DB::table('personal_access_tokens')->where('tokenable_id', $request->studentId)->delete();
        return response()->json([
            'success' => true,
            'message' => 'Password reset successfully'
        ]);
    }

    public function resendOtp(Request $request)
    {
        $request->validate([
            'studentId' => 'required|string',
        ]);

        $token = rand(100000, 999999);
        DB::table('password_reset_tokens')->updateOrInsert(
            ['id' => $request->studentId],
            [
                'token' => $token,
                'expires_at' => now()->addMinutes(5)
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'OTP token resent successfully! Expires in 5 minutes.'
        ]);
    }

    public function authProfile(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => new StudentResources($request->user('student'))
        ]);
    }

    public function logout(Request $request)
    {
        $request->user('student')->tokens()->delete();
        return response()->json([
            'success' => true,
            'message' => 'Logged out successfully'
        ]);
    }
}
