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
        Schema::create('pengembalian', function (Blueprint $table) {
            $table->id();
            $table->string('id_alat');
            $table->foreign('id_alat')
                ->references('id')
                ->on('alatpraktikum')
                ->onDelete('cascade');
            $table->unsignedBigInteger('id_peminjaman');
            $table->foreign('id_peminjaman')
                ->references('id')
                ->on('peminjaman')
                ->onDelete('cascade');
            $table->timestamp('waktu_pengembalian')->useCurrent();
            $table->timestamps();
            $table->string('keterlambatan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengembalian');
    }
};
