<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0905_crew', function (Blueprint $table) {
            $table->id();
            $table->string('station_name');
            $table->string('skill_name');
            $table->boolean('overtime_ok')->default(false);
            $table->string('badge_code');
            $table->string('emergency_name');
            $table->date('hired_on')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0905_crew');
    }
};
