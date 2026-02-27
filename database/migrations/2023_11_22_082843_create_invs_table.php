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
        Schema::create('invs', function (Blueprint $table) {
            $table->id();
            $table->string('no')->nullable();
            $table->string('type')->default('Secondary');
            $table->string('total')->default('0');
            $table->string('paid')->default('0');
            $table->string('due')->default('0');
            $table->string('roe')->default('0');
            $table->string('status')->default('Pending');
            $table->string('narrate')->nullable();
            $table->foreignId('master')->nullable()->constrained(table: 'masters', indexName: 'invs_1')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('house')->nullable()->constrained(table: 'houses', indexName: 'invs_2')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('consignee')->nullable()->constrained(table: 'clients', indexName: 'invs_3')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('created_by')->nullable()->constrained(table: 'users', indexName: 'invs_4')->cascadeOnUpdate()->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained(table: 'users', indexName: 'invs_5')->cascadeOnUpdate()->nullOnDelete();
            $table->date('approved_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invs');
    }
};
