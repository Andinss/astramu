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
            $table->foreignUuid('user_id')->nullable()->constrained('users')->nullOnDelete();

            // Kode final: {building}{type_code}{number} — contoh A201, B201.
            // building & type_code berasal dari value <select> pada form.
            $table->string('code')->unique();
            $table->char('building', 1)->index();
            $table->string('type_code', 2)->index();
            $table->unsignedInteger('number');
            $table->string('name');

            // Atribut fisik ruangan (dipakai modul inventaris, booking, jadwal).
            $table->decimal('width', 10, 2)->nullable();
            $table->decimal('height', 10, 2)->nullable();
            $table->decimal('length', 10, 2)->nullable();
            $table->integer('chair_total')->unsigned()->default(0);
            $table->string('image_room')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            // Nomor urut unik per kombinasi gedung + tipe ruangan.
            $table->unique(['building', 'type_code', 'number']);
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
