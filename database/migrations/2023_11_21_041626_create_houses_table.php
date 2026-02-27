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
        Schema::create('houses', function (Blueprint $table) {
            $table->id();
            $table->string('bl')->nullable();
            $table->string('freight')->default('COLLECT');
            $table->string('btype')->default('SURRENDER');
            $table->string('dtype')->default('PORT');
            $table->string('surrender')->default('Pending');
            $table->string('anf')->default('Pending');
            $table->string('por');
            $table->string('pol');
            $table->string('pod');
            $table->string('podel');
            $table->date('etd');
            $table->date('eta');
            $table->string('shipper')->nullable();
            $table->string('notify')->nullable();
            $table->string('saddress')->nullable();
            $table->string('caddress')->nullable();
            $table->string('naddress')->nullable();
            $table->foreignId('consignee')->nullable()->constrained(table: 'clients', indexName: 'house_1')->cascadeOnUpdate()->nullOnDelete();
            $table->foreignId('master')->nullable()->constrained(table: 'masters', indexName: 'house_2')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('created_by')->nullable()->constrained(table: 'users', indexName: 'house_3')->cascadeOnUpdate()->nullOnDelete();
            $table->foreignId('released_by')->nullable()->constrained(table: 'users', indexName: 'house_4')->cascadeOnUpdate()->nullOnDelete();
            $table->date('released_at')->nullable();
            $table->string('release')->nullable();
            $table->string('rtype')->default('Pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('houses');
    }
};
