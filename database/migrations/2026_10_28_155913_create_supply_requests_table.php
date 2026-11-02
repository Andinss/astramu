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
        Schema::create('supply_requests', function (Blueprint $table) {
            $table->uuid('id')->primary()->unique();

            // Pemohon & barang yang diminta
            $table->foreignUuid('user_id')->constrained('users')->nullOnDelete();
            $table->foreignUuid('supply_id')->constrained('supplies')->nullOnDelete();

            // Identitas pengajuan
            $table->string('code')->unique();

            // Detail permintaan
            $table->integer('quantity');
            $table->string('unit');
            $table->decimal('price_at_request', 15, 2)->unsigned()->default(0);
            $table->decimal('total_price', 15, 2)->unsigned()->default(0); // quantity × price_at_request

            // Status & alasan
            $table->enum('status', ['Pending', 'Ongoing', 'Completed', 'Rejected'])->default('Pending');
            $table->text('reason')->nullable();

            // Proses oleh admin
            $table->foreignUuid('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('processed_at')->nullable();
            $table->timestamp('completed_at')->nullable();

            $table->timestamps();

            // Index untuk pencarian & filtering
            $table->index('status');
            $table->index('user_id');
            $table->index('supply_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('supply_requests');
    }
};