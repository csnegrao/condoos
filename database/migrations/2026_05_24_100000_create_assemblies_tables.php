<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assemblies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('condo_id')->constrained()->cascadeOnDelete();
            $table->foreignId('created_by')->constrained('users');
            $table->string('title');
            $table->text('description')->nullable();
            $table->date('date');
            $table->time('time');
            $table->enum('type', ['presencial', 'online', 'hibrida'])->default('presencial');
            $table->string('location')->nullable();
            $table->enum('status', ['draft', 'open', 'closed'])->default('draft');
            $table->decimal('quorum_percent', 5, 2)->nullable();
            $table->timestamp('opened_at')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->text('minutes')->nullable();
            $table->timestamps();
        });

        Schema::create('assembly_agenda_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assembly_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('sort_order')->default(0);
            $table->string('title');
            $table->text('description')->nullable();
            $table->boolean('vote_enabled')->default(true);
            $table->timestamps();
        });

        Schema::create('assembly_votes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assembly_id')->constrained()->cascadeOnDelete();
            $table->foreignId('agenda_item_id')->constrained('assembly_agenda_items')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('unit_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('vote', ['yes', 'no', 'abstain']);
            $table->timestamp('voted_at');
            $table->unique(['agenda_item_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assembly_votes');
        Schema::dropIfExists('assembly_agenda_items');
        Schema::dropIfExists('assemblies');
    }
};
