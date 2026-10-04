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
        Schema::create('booking_details', function (Blueprint $table) {
            $table->uuid('id')->primary()->unique();
            $table->foreignUuid('booking_id')->constrained('bookings')->onDelete('cascade');
            $table->foreignUuid('facility_room_id')->constrained('facility_rooms')->onDelete('cascade');
            $table->integer('quantity');
            $table->string('handed_by')->nullable();
            $table->timestamp('handed_at')->nullable();
            $table->string('handover_image')->nullable();
            $table->timestamp('returned_at')->nullable();
            $table->string('returned_by')->nullable();
            $table->string('return_image')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_details');
    }
};
