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
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('item')->nullable();
            $table->string('base')->nullable();
            $table->string('qty')->nullable();
            $table->string('cry')->nullable();
            $table->string('roe')->nullable();
            $table->string('price')->nullable();
            $table->string('taxrate')->nullable();
            $table->string('tax')->nullable();
            $table->string('subtotal')->nullable();
            $table->foreignId('inv')->nullable()->constrained(table: 'invs', indexName: 'item_1')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('master')->nullable()->constrained(table: 'masters', indexName: 'item_2')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('house')->nullable()->constrained(table: 'houses', indexName: 'item_3')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('consignee')->nullable()->constrained(table: 'clients', indexName: 'item_4')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('created_by')->nullable()->constrained(table: 'users', indexName: 'item_5')->cascadeOnUpdate()->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
