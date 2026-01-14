<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Run the migrations.
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->string('student_id')->primary();
            $table->unsignedBigInteger('title_id');
            $table->string('surname');
            $table->string('first_name');
            $table->string('other_name')->nullable();
            $table->unsignedBigInteger('gender_id');
            $table->string('passport')->default('default.png');
            $table->string('email')->unique();
            $table->string('phone_number')->unique();
            $table->string('address');
            $table->string('password');
            $table->unsignedBigInteger('department_id');
            $table->unsignedBigInteger('program_id');
            $table->unsignedBigInteger('program_mode_id');
            $table->unsignedBigInteger('level_id');
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->timestamp('last_login')->nullable();
            $table->unsignedBigInteger('status_id')->default(1);
            $table->timestamps();

            $table->foreign('title_id')->references('title_id')->on('setup_titles')->onDelete('restrict')->onUpdate('cascade');
            $table->foreign('gender_id')->references('gender_id')->on('setup_genders')->onDelete('restrict')->onUpdate('cascade');
            $table->foreign('department_id')->references('department_id')->on('departments')->onDelete('restrict')->onUpdate('cascade');
            $table->foreign('program_id')->references('program_id')->on('setup_programs')->onDelete('restrict')->onUpdate('cascade');
            $table->foreign('program_mode_id')->references('program_mode_id')->on('setup_program_modes')->onDelete('restrict')->onUpdate('cascade');
            $table->foreign('status_id')->references('status_id')->on('setup_statuses')->onDelete('restrict')->onUpdate('cascade');
        });
    }

    // Reverse the migrations.
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
