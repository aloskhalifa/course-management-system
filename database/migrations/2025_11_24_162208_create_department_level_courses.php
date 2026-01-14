<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Run the migrations.
    public function up(): void
    {
        Schema::create('department_level_courses', function (Blueprint $table) {
            $table->id('dlc_id');
            $table->unsignedBigInteger('department_id');
            $table->unsignedBigInteger('level_id');
            $table->unsignedBigInteger('academic_semester_id');
            $table->unsignedBigInteger('course_id');
            $table->unsignedBigInteger('course_unit');
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->timestamps();

            $table->foreign('department_id')->references('department_id')->on('departments')->onDelete('restrict')->onUpdate('cascade');
            $table->foreign('level_id')->references('level_id')->on('setup_levels')->onDelete('restrict')->onUpdate('cascade');
            $table->foreign('course_id')->references('course_id')->on('courses')->onDelete('restrict')->onUpdate('cascade');
            $table->foreign('academic_semester_id')->references('academic_semester_id')->on('academic_semesters')->onDelete('restrict')->onUpdate('cascade');
        });
    }

    // Reverse the migrations.
    public function down(): void
    {
        Schema::dropIfExists('department_level_courses');
    }
};
