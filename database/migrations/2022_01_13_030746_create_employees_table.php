<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmployeesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('user_id')->nullable()->unique();
            $table->unsignedBigInteger('fingerprint_id')->nullable()->unique();
            $table->string('branch')->nullable();
            $table->integer('nik')->nullable()->unique();
            $table->unsignedBigInteger('fk_department_id');
            $table->integer('fk_divisi')->nullable();
            $table->integer('fk_section')->nullable();
            $table->integer('fk_jabatan')->nullable();
            $table->date('tanggal_diterima')->nullable();
            $table->date('tanggal_permanen')->nullable();
            $table->date('tanggal_keluar')->nullable();
            $table->integer('serikat')->nullable();
            $table->integer('fk_jadwal')->nullable();
            $table->integer('jam_kerja')->default(0);
            $table->integer('jumlah_cuti')->default(0);
            $table->integer('is_pegawai_tetap')->nullable();
            $table->integer('is_active')->default(0);
            $table->string('keterangan')->nullable();
            $table->integer('bm_os')->default(0);
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('user_id')->on('users')->references('id')
            ->onDelete('CASCADE')
            ->onUpdate('CASCADE');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('employees');
    }
}
