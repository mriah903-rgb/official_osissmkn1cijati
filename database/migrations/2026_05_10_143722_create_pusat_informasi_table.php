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
        Schema::create('pusat_informasi', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->text('isi_informasi');
            $table->date('tanggal');
            $table->string('foto')->nullable();
            $table->string('video')->nullable();
            $table->string('kategori');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pusat_informasi');
    }
};
