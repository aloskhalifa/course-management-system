<?php

namespace App\Http\Controllers\v1\Student;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Student\Student;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class StudentPassportController extends Controller
{

    public function update(Request $request, string $id)
    {
        $request->validate([
            'passport' => 'required|image|dimensions:min_width=200,min_height=200|max:2048',
        ]);

        try {
            $student = Student::findOrFail($id);

            if (
                $student->passport && $student->passport !== Student::DEFAULT_PASSPORT &&
                Storage::disk('public')->exists("passports/studentPictures/{$student->passport}")
            ) {
                Storage::disk('public')->delete("passports/studentPictures/{$student->passport}");
            }

            $file = $request->file('passport');
            $fileName = $student->student_id . Str::uuid() . '.' . $file->extension();

            $file->storeAs('passports/studentPictures', $fileName, 'public');

            $student->passport = $fileName;
            $student->save();

            return response()->json([
                'success' => true,
                'message' => 'Passport updated successfully',
                'passportUrl' => Storage::url('passports/studentPictures/' . $fileName),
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
