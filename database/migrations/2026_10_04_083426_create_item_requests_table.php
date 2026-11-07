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
        Schema::create('item_requests', function (Blueprint $table) {
            $table->uuid('id')->primary()->unique();
            $table->foreignUuid('user_id')->constrained('users')->nullOnDelete();
            $table->foreignUuid('unit_id')->constrained('units')->nullOnDelete();
            $table->string('code')->unique();
            $table->string('name')->nullable();
            $table->string('brand')->nullable();
            $table->string('spesification');
            $table->string('price');
            $table->string('total_price');
            $table->enum('item_type', ['new', 'replacement']);
            $table->string('functional');
            $table->string('quantity');
            $table->string('uom');
            $table->date('date_request');
            $table->date('date_retrieved')->nullable();
            $table->enum('urgency_level', ['urgent_important', 'important', 'urgent', 'neither_urgent_not_important']);
            $table->enum('status', ['Pending', 'Approved', 'Rejected', 'Ongoing', 'Completed'])->default('Pending');
            $table->text('reject_reason')->nullable();
            $table->string('reference_url');

            // Alur ACC dua tahap.
            $table->foreignUuid('biro_approved_by')->nullable();
            $table->timestamp('biro_approved_at')->nullable();
            $table->foreignUuid('warek_approved_by')->nullable();
            $table->timestamp('warek_approved_at')->nullable();

            // Referensi data inventaris hasil pengambilan barang.
            $table->foreignUuid('inventory_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('item_requests');
    }
};
