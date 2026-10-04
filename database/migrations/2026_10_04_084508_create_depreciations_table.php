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
        Schema::create('depreciations', function (Blueprint $table) {
            $table->uuid('id')->primary()->unique();
            $table->foreignUuid('inventory_id')->constrained('inventories')->nullOnDelete();
            $table->decimal('depreciation_amount', 10, 2);
            $table->decimal('accumulated_depreciation', 10, 2);
            $table->date('depreciation_date');
            $table->decimal('book_value', 10, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('depreciations');
    }
};
