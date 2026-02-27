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
        Schema::create('masters', function (Blueprint $table) {
            $table->id();
            $table->string('bk')->nullable();
            $table->string('bl')->nullable();
            $table->string('freight')->default('COLLECT');
            $table->string('stype')->default('FCL');
            $table->string('etype')->default('40DRY');
            $table->string('btype')->default('WAYBILL');
            $table->string('dtype')->default('PORT');
            $table->string('surrender')->default('Pending');
            $table->string('anf')->default('Pending');
            $table->string('inv')->nullable();
            $table->string('amount')->nullable();
            $table->string('recipt')->nullable();
            $table->string('vvoy')->nullable();
            $table->string('line')->nullable();
            $table->string('por')->nullable();
            $table->string('pol')->nullable();
            $table->string('pod')->nullable();
            $table->string('podel')->nullable();
            $table->date('etd')->nullable();
            $table->date('eta')->nullable();
            $table->foreignId('created_by')->nullable()->constrained(table: 'users', indexName: 'master_created_by')->cascadeOnUpdate()->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('masters');
    }
};
