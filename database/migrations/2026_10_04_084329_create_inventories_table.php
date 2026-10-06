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
        Schema::create('inventories', function (Blueprint $table) {
            $table->uuid('id')->primary()->unique();
            $table->foreignUuid('item_request_detail_id')->constrained('item_request_details')->nullOnDelete();
            $table->foreignUuid('item_category_id')->constrained('item_categories')->nullOnDelete();
            $table->foreignUuid('user_id')->constrained('users')->nullOnDelete();
            $table->string('name');
            $table->decimal('purchase_price', 10, 2);
            $table->string('code')->unique();
            $table->string('description')->nullable();
            $table->integer('quantity');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventories');
    }
};
