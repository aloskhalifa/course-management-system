<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('setup_log_activities', function (Blueprint $table) {
            $table->id();
            $table->string('performed_by');
            $table->string('user_type');
            $table->string('action');
            $table->text('description');
            $table->string('ip_address');
            $table->string('device_model');
            $table->string('browser_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('setup_log_activities');
    }
};
