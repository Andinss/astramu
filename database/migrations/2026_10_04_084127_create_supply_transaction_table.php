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
        Schema::create('supply_transaction', function (Blueprint $table) {
            $table->uuid('id')->primary()->unique();
            $table->foreignUuid('supply_id')->constrained('supplies')->nullOnDelete();
            $table->enum('transaction_type', ['in', 'out']);
            $table->integer('quantity');
            $table->decimal('reserve_price', 10, 2);
            $table->decimal('total_price', 10, 2);
            $table->string('description')->nullable();
            $table->date('transaction_date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('supply_transaction');
    }
};
