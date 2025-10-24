<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateJadwalShiftTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('jadwal_shift', function (Blueprint $table) {
            $table->id();
            $table->integer('fk_finger');
            $table->integer('user_id');
            $table->timestamp('jadwal_masuk');
            $table->timestamp('masuk_jam');
            $table->timestamp('jadwal_pulang')->nullable();
            $table->timestamp('pulang_jam')->nullable();
            $table->float('min_jam')->nullable();
            $table->float('min_menit')->nullable();
            $table->float('terlambat',10,2)->nullable();
            $table->float('perbedaan',10,2)->nullable();
            $table->float('standar_jam',10,2)->nullable();
            $table->integer('check')->default(0);
            $table->float('potongan',12,2)->nullable();
            $table->integer('shift')->nullable();
            $table->string('keterangan')->nullable();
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
        Schema::dropIfExists('jadwal_shift');
    }
}
