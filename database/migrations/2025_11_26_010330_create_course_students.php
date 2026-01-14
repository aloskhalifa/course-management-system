<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Run the migrations.
    public function up(): void
    {
        Schema::create('course_students', function (Blueprint $table) {
            $table->id('course_student_id');
            $table->string('student_id');
            $table->unsignedBigInteger('course_id');
            $table->unsignedBigInteger('academic_semester_id');
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->timestamps();

            $table->foreign('student_id')->references('student_id')->on('students')->onDelete('restrict')->onUpdate('cascade');
            $table->foreign('course_id')->references('course_id')->on('courses')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('academic_semester_id')->references('academic_semester_id')->on('academic_semesters')->onDelete('restrict')->onUpdate('cascade');

            $table->unique(['student_id', 'course_id', 'academic_semester_id'], 'course_student_unique');
        });
    }

    // Reverse the migrations.
    public function down(): void
    {
        Schema::dropIfExists('course_students');
    }
};
