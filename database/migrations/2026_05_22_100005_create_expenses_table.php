<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('condo_id');
            $table->string('category');    // manutencao, agua_gas, energia, limpeza, seguranca, administracao, obras, funcionarios, outros
            $table->string('description');
            $table->decimal('amount', 10, 2);
            $table->date('date');
            $table->string('paid_to')->nullable();  // fornecedor/prestador
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
