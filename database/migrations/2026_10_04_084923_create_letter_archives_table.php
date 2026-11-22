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
        Schema::create('letter_archives', function (Blueprint $table) {
            $table->uuid('id')->primary()->unique();
            $table->foreignUuid('user_id')->constrained('users')->nullOnDelete();
            $table->string('letter_number');
            $table->string('letter_title');
            $table->enum('letter_type', ['SK', 'Usulan', 'Pengadaan', 'PCM', 'Ujian/Skripsi', 'Legalitas']);
            $table->date('date_archive');
            $table->string('letter_file')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('letter_archives');
    }
};
