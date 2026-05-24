<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fees', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('condo_id');
            $table->unsignedInteger('year');
            $table->unsignedInteger('month');
            $table->string('description');              // "Taxa condominial", "Fundo de reserva"
            $table->decimal('base_amount', 10, 2);      // valor por unidade (ou base para rateio)
            $table->string('distribution')->default('flat'); // flat | proportional
            $table->date('due_date');
            $table->string('status')->default('open');  // open | collecting | closed
            $table->unsignedBigInteger('created_by')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('fee_charges', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('condo_id');
            $table->unsignedBigInteger('fee_id');
            $table->unsignedBigInteger('unit_id');
            $table->decimal('amount', 10, 2);
            $table->date('due_date');
            $table->string('status')->default('pending'); // pending | paid | overdue | exempt
            $table->date('paid_at')->nullable();
            $table->string('payment_method', 50)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['fee_id', 'unit_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fee_charges');
        Schema::dropIfExists('fees');
    }
};
