<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->uuid('id')->primary()->unique();
            $table->foreignUuid('user_id')->constrained('users')->nullOnDelete();
            $table->string('code')->unique();
            $table->string('name_building');
            $table->decimal('width', 10, 2)->unsigned();
            $table->decimal('height', 10, 2)->unsigned();
            $table->decimal('length', 10, 2)->unsigned();
            $table->integer('chair_total')->unsigned()->default(0);
            $table->string('image_room')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
