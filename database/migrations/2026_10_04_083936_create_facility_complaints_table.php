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
        Schema::create('facility_complaints', function (Blueprint $table) {
            $table->uuid('id')->primary()->unique();
            $table->foreignUuid('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignUuid('facility_room_id')->constrained('facility_rooms')->onDelete('cascade');
            $table->text('complaint');
            $table->enum('status', ['Pending', 'In Progress', 'Resolved'])->default('Pending');
            $table->string('image_complaint')->nullable();
            $table->string('image_response')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('facility_complaints');
    }
};
