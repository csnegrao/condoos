<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('common_areas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('condo_id');
            $table->string('name');                         // Salão de festas, Piscina, Academia...
            $table->string('icon')->default('🏠');          // emoji para UI
            $table->text('description')->nullable();
            $table->unsignedInteger('capacity')->default(0); // 0 = sem limite
            $table->unsignedInteger('max_hours')->default(4);// max por reserva
            $table->string('open_time')->default('08:00');   // HH:MM
            $table->string('close_time')->default('22:00');
            $table->json('available_days')->nullable();      // [0,1,2,3,4,5,6] dom-sáb
            $table->decimal('fee', 8, 2)->default(0);       // taxa de reserva
            $table->boolean('requires_approval')->default(true);
            $table->boolean('is_active')->default(true);
            $table->text('rules')->nullable();
            $table->timestamps();

            $table->foreign('condo_id')->references('id')->on('condos')->cascadeOnDelete();
        });

        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('condo_id');
            $table->unsignedBigInteger('area_id');
            $table->unsignedBigInteger('unit_id');
            $table->unsignedBigInteger('requested_by');     // user_id
            $table->date('date');
            $table->string('start_time');                   // HH:MM
            $table->string('end_time');                     // HH:MM
            $table->string('status')->default('pending');   // pending|approved|rejected|cancelled
            $table->unsignedBigInteger('reviewed_by')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('condo_id')->references('id')->on('condos')->cascadeOnDelete();
            $table->foreign('area_id')->references('id')->on('common_areas')->cascadeOnDelete();
            $table->foreign('unit_id')->references('id')->on('units')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
        Schema::dropIfExists('common_areas');
    }
};
