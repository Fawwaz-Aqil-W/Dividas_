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
        Schema::create('cicilan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pinjaman_id')->constrained('pinjaman')->onDelete('cascade');
            $table->decimal('jumlah', 15, 2);
            $table->timestamp('jatuh_tempo');
            $table->timestamp('dibayar_pada')->nullable();
            $table->string('bukti_pembayaran')->nullable();
            $table->string('status')->default('belum_dibayar'); // Contoh: belum_dibayar, lunas
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cicilan');
    }
};

