<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0900_record', function (Blueprint $table) {
            $table->id();
            $table->string('folio_no');
            $table->string('room_code');
            $table->decimal('room_rate', 12, 2)->default(0);
            $table->unsignedInteger('qty_done')->default(0);
            $table->string('priority_band');
            $table->dateTime('window_start')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0900_record');
    }
};
