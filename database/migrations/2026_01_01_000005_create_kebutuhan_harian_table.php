<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kebutuhan_harian', function (Blueprint $table) {
            $table->id('id_kebutuhan');
            $table->foreignId('id_user')
                ->nullable()
                ->constrained('users', 'id_user')
                ->nullOnDelete();
            $table->string('nama_kebutuhan', 150);
            $table->enum('kategori', ['Makanan', 'Kebersihan', 'Kesehatan', 'Lainnya']);
            $table->string('jumlah', 60);
            $table->enum('status', ['Belum Terpenuhi', 'Sudah Terpenuhi'])->default('Belum Terpenuhi');
            $table->date('tanggal_input');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kebutuhan_harian');
    }
};