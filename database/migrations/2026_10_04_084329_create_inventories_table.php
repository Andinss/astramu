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
            $table->foreignUuid('user_id')->constrained('users')->nullOnDelete();
            $table->foreignUuid('room_id')->nullable()->constrained('rooms')->nullOnDelete();
            $table->string('code')->unique();
            $table->string('name');
            $table->string('category');
            $table->string('qr_token')->unique()->nullable();
            $table->string('brand')->nullable();
            $table->string('serial_number')->nullable();
            $table->string('pic_name')->nullable();
            $table->string('quantity')->nullable();
            $table->string('unit')->nullable();
            $table->enum('condition', ['baik', 'rusak', 'diperbaiki'])->default('baik');
            $table->date('acquired_at')->nullable();
            $table->decimal('price', 15, 2)->unsigned()->default(0);
            $table->string('image_inventory')->nullable();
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
