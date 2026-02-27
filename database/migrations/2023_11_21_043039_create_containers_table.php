<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('containers', function (Blueprint $table) {
            $table->id();
            $table->string('cont')->nullable();
            $table->string('seal')->nullable();
            $table->string('goods')->nullable();
            $table->string('weight')->nullable();
            $table->string('cbm')->nullable();
            $table->string('unit')->default('0');
            $table->string('pkg')->default('0');
            $table->foreignId('master')->nullable()->constrained(table: 'masters', indexName: 'cont_master')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('house')->nullable()->constrained(table: 'houses', indexName: 'cont_house')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('created_by')->nullable()->constrained(table: 'users', indexName: 'cont_created_by')->cascadeOnUpdate()->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('containers');
    }
};
