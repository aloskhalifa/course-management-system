<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('academic_semesters', function (Blueprint $table) {
            $table->id('academic_semester_id');
            $table->unsignedBigInteger('session_id');
            $table->unsignedBigInteger('semester_id');
            $table->timestamps();

            $table->foreign('session_id')->references('session_id')->on('academic_sessions')->onDelete('restrict')->onUpdate('cascade');
            $table->foreign('semester_id')->references('semester_id')->on('setup_semesters')->onDelete('restrict')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('academic_semesters');
    }
};