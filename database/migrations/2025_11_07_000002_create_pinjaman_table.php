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
        Schema::create('pinjaman', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->decimal('jumlah', 15, 2);
            $table->decimal('fee', 15, 2)->nullable();
            $table->decimal('bunga', 5, 2)->nullable(); // Meskipun tidak dipakai, ada di model
            $table->integer('tenor_bulan');
            $table->decimal('angsuran_bulanan', 15, 2);
            $table->text('tujuan')->nullable();
            $table->string('status')->default('pending');
            $table->timestamp('mulai')->nullable();
            $table->timestamp('selesai')->nullable();
            $table->timestamp('disetujui_pada')->nullable();
            $table->foreignId('disetujui_oleh')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('ditolak_pada')->nullable();
            $table->foreignId('ditolak_oleh')->nullable()->constrained('users')->onDelete('set null');
            $table->text('alasan_ditolak')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pinjaman');
    }
};

