<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('izins', function (Blueprint $table) {
        $table->id();
        $table->string('nama');
        $table->string('nip');
        $table->text('alasan');
        $table->date('tanggal');
        $table->time('jam_keluar');
        $table->time('jam_kembali')->nullable();
        $table->timestamps();
    });
}
};
