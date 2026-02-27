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
        Schema::create('ledgers', function (Blueprint $table) {
            $table->id();
            $table->string('narrate')->nullable();
            $table->string('type')->nullable();
            $table->string('debit')->default('0');
            $table->string('credit')->default('0');
            $table->string('balance')->default('0');
            $table->foreignId('inv')->nullable()->constrained(table: 'invs', indexName: 'led_1')->cascadeOnUpdate()->nullOnDelete();
            $table->foreignId('rcpt')->nullable()->constrained(table: 'rcpts', indexName: 'led_2')->cascadeOnUpdate()->nullOnDelete();
            $table->foreignId('client')->nullable()->constrained(table: 'clients', indexName: 'led_3')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('created_by')->nullable()->constrained(table: 'users', indexName: 'led_4')->cascadeOnUpdate()->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ledgers');
    }
};
