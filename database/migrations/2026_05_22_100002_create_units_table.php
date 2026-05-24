<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('condo_id');
            $table->unsignedBigInteger('block_id')->nullable();
            $table->string('number', 20);           // "101", "42B", "Casa 3"
            $table->string('floor', 10)->nullable(); // "1", "Térreo", "Cobertura"
            $table->string('type')->default('apartment'); // apartment, house, penthouse, commercial
            $table->string('status')->default('vacant'); // occupied, vacant
            $table->decimal('fraction', 8, 4)->default(1.0000); // fração ideal
            $table->decimal('area_sqm', 8, 2)->nullable();
            $table->string('notes')->nullable();
            // Residents (set after user creation)
            $table->unsignedBigInteger('owner_id')->nullable();
            $table->unsignedBigInteger('tenant_id')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('units');
    }
};
