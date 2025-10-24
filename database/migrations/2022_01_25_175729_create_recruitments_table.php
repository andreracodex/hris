<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRecruitmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('recruitments', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('last_name')->nullable();
            $table->string('email')->unique()->nullable();
            $table->string('tempat_lahir')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->integer('agama')->nullable();
            $table->bigInteger('nomor_ktp')->nullable();
            $table->string('provinsi_ktp')->nullable();
            $table->string('kabupaten_ktp')->nullable();
            $table->string('kecamatan_ktp')->nullable();
            $table->string('kelurahan_ktp')->nullable();
            $table->string('desa_ktp')->nullable();
            $table->string('rw_ktp')->nullable();
            $table->string('rt_ktp')->nullable();
            $table->string('dusun')->nullable();
            $table->text('alamat_ktp')->nullable();
            $table->integer('jenis_kelamin_ktp')->nullable();
            $table->string('image_ktp')->nullable();
            $table->string('path')->nullable();
            $table->string('real_path')->nullable();
            $table->integer('pendidikan')->nullable();
            $table->string('pendidikan_keterangan')->nullable();
            $table->text('nomor_telepon_1')->nullable();
            $table->text('nomor_telepon_2')->nullable();
            $table->text('alamat_domisili')->nullable();
            $table->text('keterangan')->nullable();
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
        Schema::dropIfExists('recruitments');
    }
}
