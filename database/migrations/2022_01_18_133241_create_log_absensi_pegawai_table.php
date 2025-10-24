<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLogAbsensiPegawaiTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('log_absensi_pegawai', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('uid');
            $table->string('name');
            $table->string('fingerprint_id');
            $table->string('verify_mode');
            $table->timestamp('waktu_check_log');
            $table->integer('status_check_log');
            $table->string('group_check_log');
            $table->integer('flag_log')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('log_absensi_pegawai');
    }
}
