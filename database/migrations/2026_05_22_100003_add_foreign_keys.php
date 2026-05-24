<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreign('condo_id')->references('id')->on('condos')->nullOnDelete();
            $table->foreign('unit_id')->references('id')->on('units')->nullOnDelete();
        });

        Schema::table('blocks', function (Blueprint $table) {
            $table->foreign('condo_id')->references('id')->on('condos')->cascadeOnDelete();
        });

        Schema::table('units', function (Blueprint $table) {
            $table->foreign('condo_id')->references('id')->on('condos')->cascadeOnDelete();
            $table->foreign('block_id')->references('id')->on('blocks')->nullOnDelete();
            $table->foreign('owner_id')->references('id')->on('users')->nullOnDelete();
            $table->foreign('tenant_id')->references('id')->on('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('units', fn($t) => $t->dropForeign(['condo_id','block_id','owner_id','tenant_id']));
        Schema::table('blocks', fn($t) => $t->dropForeign(['condo_id']));
        Schema::table('users', fn($t) => $t->dropForeign(['condo_id','unit_id']));
    }
};
