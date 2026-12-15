<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Satu baris = satu periode penyusutan (bulanan). Akumulasi dan nilai
     * buku sengaja tidak disimpan karena dapat dihitung dari nominal
     * pengurang tiap periode (lihat App\Services\DepreciationService).
     */
    public function up(): void
    {
        Schema::create('depreciations', function (Blueprint $table) {
            $table->uuid('id')->primary()->unique();
            $table->foreignUuid('inventory_id')->constrained('inventories')->cascadeOnDelete();
            $table->decimal('depreciation_amount', 15, 2);
            $table->date('depreciation_date');
            $table->timestamps();

            // Satu aset hanya boleh punya satu baris per periode (bulan).
            $table->unique(['inventory_id', 'depreciation_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('depreciations');
    }
};
