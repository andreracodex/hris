<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePinjamanTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pinjaman', function (Blueprint $table) {
            $table->id();
            $table->integer('employee_id')->nullable();
            $table->bigInteger('jumlah_pinjaman_awal')->nullable();
            $table->float('bunga')->nullable();
            $table->integer('banyak_cicilan')->nullable();
            $table->integer('jumlah_cicilan')->nullable();
            $table->integer('cicilan')->default(0);
            $table->integer('jumlah_pinjaman_terbayar')->default(0);
            $table->integer('status')->default(0);
            $table->integer('jenis_pinjaman')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pinjaman');
    }
}
