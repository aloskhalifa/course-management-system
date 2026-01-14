<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('program_mode_levels', function (Blueprint $table) {
            $table->id('pml_id');
            $table->unsignedBigInteger('program_mode_id');
            $table->unsignedBigInteger('level_id');
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->timestamps();

            $table->foreign('program_mode_id')->references('program_mode_id')->on('setup_program_modes')->onDelete('restrict')->onUpdate('cascade');
            $table->foreign('level_id')->references('level_id')->on('setup_levels')->onDelete('restrict')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('program_mode_levels');
    }
};
