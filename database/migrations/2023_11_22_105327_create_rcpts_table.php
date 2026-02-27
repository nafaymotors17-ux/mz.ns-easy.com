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
        Schema::create('rcpts', function (Blueprint $table) {
            $table->id();
            $table->string('mode')->default('FNB');
            $table->string('amount')->default('0');
            $table->string('ref')->nullable();
            $table->string('narrate')->nullable();
            $table->foreignId('inv')->nullable()->constrained(table: 'invs', indexName: 'rcpt_1')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('master')->nullable()->constrained(table: 'masters', indexName: 'rcpt_2')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('house')->nullable()->constrained(table: 'houses', indexName: 'rcpt_3')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('consignee')->nullable()->constrained(table: 'clients', indexName: 'rcpt_4')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('created_by')->nullable()->constrained(table: 'users', indexName: 'rcpt_5')->cascadeOnUpdate()->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rcpts');
    }
};
