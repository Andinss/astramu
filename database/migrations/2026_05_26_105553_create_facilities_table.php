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
    Schema::create('facilities', function (Blueprint $table) {
        $table->uuid('id')->primary()->unique();
        $table->foreignUuid('user_id')->constrained('users')->nullOnDelete();
        $table->string('name');
        $table->string('code');
        $table->string('quantity');
        $table->string('merk');
        $table->string('image_facility')->nullable();
        $table->boolean('is_active')->default(true);
        $table->string('description')->nullable();
        $table->timestamps();
    });


}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('facilities');
    }
};
