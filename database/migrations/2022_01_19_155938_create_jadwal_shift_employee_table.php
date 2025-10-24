<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateJadwalShiftEmployeeTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('jadwal_shift_employee', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->time('start_kerja');
            $table->time('end_kerja');
            $table->integer('group');
            $table->float('total_jam',10,2)->default(0);
            $table->float('jam_kerja',10,2)->default(0);
            $table->integer('is_active')->default(1);
            $table->string('keterangan');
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
        Schema::dropIfExists('jadwal_shift_employee');
    }
}
