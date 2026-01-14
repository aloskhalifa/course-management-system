<?php

namespace App\Http\Controllers\v1\Admin;

use App\Models\Admin\Staff;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Services\LogActivities;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use App\Services\Cache\ClearCacheService;

class StaffPassportController extends Controller
{

    public function update(Request $request, string $id)
    {
        $request->validate([
            'passport' => 'required|image|dimensions:min_width=200,min_height=200|max:2048',
        ]);

        try {
            $staff = Staff::findOrFail($id);

            if (
                $staff->passport && $staff->passport !== Staff::DEFAULT_PASSPORT &&
                Storage::disk('public')->exists("passports/staffPictures/{$staff->passport}")
            ) {
                Storage::disk('public')->delete("passports/staffPictures/{$staff->passport}");
            }

            $file = $request->file('passport');
            $fileName = $staff->staff_id . Str::uuid() . '.' . $file->extension();

            $file->storeAs('passports/staffPictures', $fileName, 'public');

            $staff->passport = $fileName;
            $staff->save();

            ClearCacheService::clearAllCaches("staff_list");

            LogActivities::activityLog(
                auth('staff')->id() ?? 'SYSTEM',
                'staff',
                'passport_update',
                'staff with STAFFID: ' . $staff->staff_id . ' updated their profile picture.'
            );

            return response()->json([
                'success' => true,
                'message' => 'Passport updated successfully',
                'passportUrl' => Storage::url('passports/staffPictures/' . $fileName),
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update passport',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
