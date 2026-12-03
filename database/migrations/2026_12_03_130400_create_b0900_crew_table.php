<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0900_crew', function (Blueprint $table) {
            $table->id();
            $table->string('badge_code');
            $table->text('crew_note')->nullable();
            $table->string('language_name');
            $table->date('hired_on')->nullable();
            $table->unsignedInteger('hours_week')->default(0);
            $table->boolean('overtime_ok')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0900_crew');
    }
};
