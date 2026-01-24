<?php

namespace App\Http\Controllers\v1\Admin\Auth;

use Carbon\Carbon;
use App\Models\Admin\Staff;
use Jenssegers\Agent\Agent;
use Illuminate\Http\Request;
use App\Services\LogActivities;
use App\Models\Admin\UserDevice;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Password;
use App\Http\Resources\Staff\StaffResources;

class StaffAuthController extends Controller
{
    public function login(Request $request)
    {
        $validate = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $staff = Staff::where('email', $validate['email'])->first();
        if (!$staff || !Hash::check($validate['password'], $staff->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid credentials'
            ], 401);
        }
        if ($staff->status_id !== 1) {
            return response()->json([
                'success' => false,
                'message' => 'Account suspended. Please contact support.'
            ], 403);
        }

        $deviceId = $request->header('X-Device-ID');

        if (!$deviceId) {
            return response()->json([
                'success' => false,
                'message' => 'Device ID is required.'
            ], 403);
        }

        $device = UserDevice::where('user_id', $staff->staff_id)
            ->where('device_id', $deviceId)
            ->whereNotNull('verified_at')
            ->first();

        if ($device) {
            $staff->tokens()->delete();
            $tokenResult = $staff->createToken('staff_token');
            $tokenResult->accessToken->device_id = $deviceId;
            $tokenResult->accessToken->save();
            $token = $tokenResult->plainTextToken;
            $staff->last_login = now();
            $staff->save();

            $roleName = $staff->getRoleNames()->first() ?? 'no assigned';
            LogActivities::activityLog(
                $staff->staff_id,
                'staff',
                'login',
                'staff with STAFFID: ' . $staff->staff_id . ' and ' . $roleName . ' role has succesfully logged in to the system.'
            );

            return response()->json([
                'success' => true,
                'message' => 'Login successful.',
                'otpRequired' => false,
                'accessToken' => $token,
                'tokenType' => 'Bearer'
            ], 200);
        }

        $otpCode = rand(100000, 999999);
        DB::table('otps')->updateOrInsert(
            ['user_id' => $staff->staff_id,],
            [
                'otp_code' => Hash::make($otpCode),
                'expires_at' => Carbon::now()->addMinutes(10),
                'created_at' => now(),
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'OTP sent to your email address. Please verify to complete login.',
            'otpRequired' => true,
            'otp' => $otpCode
        ], 200);
    }

    public function loginNewDevice(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otpCode' => 'required|string|digits:6',
        ]);

        $deviceId = $request->header('X-Device-ID');

        if (!$deviceId) {
            return response()->json([
                'success' => false,
                'message' => 'Device ID is required.'
            ], 403);
        }

        $staff = Staff::where('email', $request->email)->first();

        if (!$staff) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid email address.'
            ], 401);
        }

        $otpRecord = DB::table('otps')
            ->where('user_id', $staff->staff_id)
            ->first();

        if (!$otpRecord) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired OTP.'
            ], 401);
        }

        if (Carbon::now()->gt($otpRecord->expires_at)) {
            DB::table('otps')->where('user_id', $staff->staff_id)->delete();

            return response()->json([
                'success' => false,
                'message' => 'OTP has expired.'
            ], 401);
        }

        if (!Hash::check((string) $request->otpCode, $otpRecord->otp_code)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid OTP code.'
            ], 401);
        }

        $agent = new Agent();
        UserDevice::updateOrCreate(
            [
                'user_id' => $staff->staff_id,
            ],
            [
                'device_id' => $deviceId,
                'verified_at' => now(),
                'device_type' => $agent->device()
            ]
        );

        $roleName = $staff->getRoleNames()->first() ?? 'no assigned';
        LogActivities::activityLog(
            $staff->staff_id,
            'staff',
            'new_device_login',
            'staff with STAFFID: ' . $staff->staff_id . ' and ' . $roleName . ' role has succesfully logged in to the system with a new device.'
        );

        DB::table('otps')->where('user_id', $staff->staff_id)->delete();

        $staff->tokens()->delete();
        $tokenResult = $staff->createToken('staff_token');
        $tokenResult->accessToken->device_id = $deviceId;
        $tokenResult->accessToken->save();
        $token = $tokenResult->plainTextToken;
        $staff->last_login = now();
        $staff->save();

        return response()->json([
            'success' => true,
            'message' => 'OTP verified. Login successful.',
            'accessToken' => $token,
            'tokenType' => 'Bearer',
        ], 200);
    }

    public function sendPasswordResetLink(Request $request, $resendLink = false)
    {
        $validate = $request->validate([
            'email' => 'required|string|email'
        ]);

        $staff = Staff::where('email', $validate['email'])->first();

        if ($staff->status_id !== 1) {
            return response()->json([
                'success' => false,
                'message' => 'Account suspended. Please contact support.'
            ], 403);
        }

        $status = Password::broker('staff')->sendResetLink([
            'email' => $validate['email'],
        ]);
        if ($status === Password::RESET_LINK_SENT) {
            return response()->json([
                'success' => true,
                'message' => $resendLink ? 'Password reset link resent to your email address.' : 'Password reset link sent to your email address.',
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => 'Unable to send password reset link. Please try again later.',
        ], 500);
    }

    public function finishPasswordReset(Request $request)
    {
        $validated = $request->validate([
            'token' => 'required|string',
            'staffId' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $staff = Staff::where('staff_id', $validated['staffId'])->first();
        if (Hash::check($validated['password'], $staff->password)) {
            return response()->json([
                'success' => false,
                'message' => 'New password cannot be the same as old password.'
            ], 400);
        }
        if ($staff->status_id !== 1) {
            return response()->json([
                'success' => false,
                'message' => 'Account suspended. Please contact support.'
            ], 403);
        }

        $status = Password::broker('staff')->reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($staff, $password) {
                $staff->password = Hash::make($password);
                $staff->save();
                $staff->tokens()->delete();
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            UserDevice::where('user_id', $staff->staff_id)->delete();
              
            LogActivities::activityLog(
                $staff->staff_id,
                'staff',
                'password_reset',
                'staff with STAFFID: ' . $staff->staff_id . ' has succesfully reset their passsword.'
            );

            return response()->json([
                'success' => true,
                'message' => 'Password has been reset successfully.'
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => 'Failed to reset password. Please try again.',
        ], 500);
    }

    public function resendPasswordResetLink(Request $request)
    {
        return $this->sendPasswordResetLink($request, true);
    }

    public function authProfile(Request $request)
    {
        $staff = $request->user('staff');
        $staffData = Cache::remember("staff_profile_{$staff->staff_id}", now()->addMonth(1), function () use ($staff) {
            return new StaffResources($staff);
        });

        return response()->json([
            'success' => true,
            'data' => $staffData,
        ], 200);
    }

    public function logout(Request $request)
    {
        $staff = $request->user('staff');
        $staff->tokens()->delete();
        $roleName = $staff->getRoleNames()->first() ?? 'no assigned';
        LogActivities::activityLog(
            $staff->staff_id,
            'staff',
            'logout',
            'Staff with STAFFID: ' . $staff->staff_id . ' and ' . $roleName . ' role has logged out of the system.'
        );

        return response()->json([
            'success' => true,
            'message' => 'Logged out successfully'
        ]);
    }
}
