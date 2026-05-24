<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Comunicados
        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('condo_id');
            $table->unsignedBigInteger('created_by');
            $table->string('title');
            $table->text('body');
            $table->string('category')->default('general'); // general|maintenance|security|finance|event
            $table->string('priority')->default('normal');  // low|normal|high|urgent
            $table->boolean('pinned')->default(false);
            $table->timestamps();

            $table->foreign('condo_id')->references('id')->on('condos')->cascadeOnDelete();
        });

        // Ocorrências
        Schema::create('occurrences', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('condo_id');
            $table->unsignedBigInteger('reported_by');
            $table->unsignedBigInteger('unit_id')->nullable();
            $table->string('title');
            $table->text('description');
            $table->string('category')->default('other'); // noise|damage|security|cleanliness|other
            $table->string('status')->default('open');    // open|in_progress|resolved|closed
            $table->string('priority')->default('normal');
            $table->unsignedBigInteger('assigned_to')->nullable();
            $table->text('resolution')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();

            $table->foreign('condo_id')->references('id')->on('condos')->cascadeOnDelete();
        });

        // Visitantes / Portaria
        Schema::create('visitors', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('condo_id');
            $table->unsignedBigInteger('unit_id');
            $table->unsignedBigInteger('registered_by'); // porteiro
            $table->string('name');
            $table->string('document')->nullable();      // CPF / RG
            $table->string('vehicle_plate')->nullable();
            $table->string('reason')->nullable();
            $table->timestamp('entered_at');
            $table->timestamp('left_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('condo_id')->references('id')->on('condos')->cascadeOnDelete();
            $table->foreign('unit_id')->references('id')->on('units')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visitors');
        Schema::dropIfExists('occurrences');
        Schema::dropIfExists('announcements');
    }
};
