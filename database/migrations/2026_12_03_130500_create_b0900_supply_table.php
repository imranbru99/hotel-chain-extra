<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0900_supply', function (Blueprint $table) {
            $table->id();
            $table->string('contact_name');
            $table->unsignedInteger('min_order')->default(0);
            $table->date('contract_until')->nullable();
            $table->string('warehouse_name');
            $table->date('next_delivery')->nullable();
            $table->boolean('preferred')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0900_supply');
    }
};
