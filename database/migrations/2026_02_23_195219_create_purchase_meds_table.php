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
        Schema::create('purchase_meds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('medicine_id')->constrained('medicines')->onDelete('cascade');
            $table->foreignId('supplier_id')->constrained('suppliers')->onDelete('cascade');
            $table->date('billdate');
            $table->string('batch_no');
            $table->date('expiry_date'); // 
            $table->enum('type', ['tablet', 'syrup', 'injection', 'drop', 'drip', 'others']);
            $table->integer('quantity');
            $table->decimal('price_per_unit', 10, 2); // string ki jagah decimal
            $table->decimal('total_price', 10, 2);
            $table->string('bill_path')->nullable();
            $table->integer('month');
            $table->integer('year');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_meds');
    }
};
