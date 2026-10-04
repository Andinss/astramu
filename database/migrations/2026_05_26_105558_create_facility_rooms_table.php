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
    Schema::create('facility_rooms', function (Blueprint $table) {
        $table->uuid('id')->primary()->unique();
        $table->foreignUuid('facilities_id')->constrained('facilities')->nullOnDelete();
        $table->foreignUuid('room_id')->constrained('rooms')->nullOnDelete();
        $table->integer('quantity');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('facility_rooms');
    }
};
