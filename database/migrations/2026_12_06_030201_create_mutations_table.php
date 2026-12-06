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
    Schema::create('mutations', function (Blueprint $table) {
        $table->id();

        $table->foreignId('item_id')
            ->constrained('items')
            ->restrictOnDelete();

        $table->foreignId('source_location_id')
            ->constrained('locations')
            ->restrictOnDelete();

        $table->foreignId('destination_location_id')
            ->constrained('locations')
            ->restrictOnDelete();

        $table->foreignId('destination_item_id')
            ->nullable()
            ->constrained('items')
            ->nullOnDelete();

        $table->unsignedInteger('jumlah');
        $table->date('tanggal_mutasi');
        $table->text('keterangan')->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mutations');
    }
};
