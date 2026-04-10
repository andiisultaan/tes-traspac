<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pegawais', function (Blueprint $table) {
            $table->id();
            $table->string('nip')->nullable()->unique();
            $table->unsignedBigInteger('golongan_id');
            $table->unsignedBigInteger('jabatan_id')->nullable();
            $table->unsignedBigInteger('unit_kerja_id')->nullable();
            $table->string('nama_lengkap')->nullable();
            $table->string('tempat_lahir')->nullable();
            $table->string('alamat')->nullable();
            $table->date('tanggal_lahir');
            $table->string('jenkel');
            $table->string('agama');
            $table->string('no_hp')->nullable();
            $table->string('npwp')->nullable();
            $table->string('foto')->nullable();
            $table->timestamps();

            $table->foreign('golongan_id')
                ->references('id')
                ->on('golongans')
                ->onUpdate('cascade')
                ->onDelete('restrict');

            $table->foreign('jabatan_id')
                ->references('id')
                ->on('jabatans')
                ->onUpdate('cascade')
                ->onDelete('restrict');

            $table->foreign('unit_kerja_id')
                ->references('id')
                ->on('unit_kerjas')
                ->onUpdate('cascade')
                ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pegawais');
    }
};
