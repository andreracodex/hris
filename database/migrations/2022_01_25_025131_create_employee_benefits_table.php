<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmployeeBenefitsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('employee_benefits', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('fk_pegawai');
            $table->integer('fk_status_payment');
            $table->integer('fk_kelompok_costing');
            $table->integer('fk_bank');
            $table->float('gaji_pokok', 12, 2);
            $table->float('gaji_tunjangan', 12, 2);
            $table->float('tabungan_koperasi', 12, 2)->default(0);
            $table->string('nomor_rekening');
            $table->string('nomor_npwp');
            $table->integer('npwp_status')->nullable();
            $table->integer('jumlah_anak')->nullable();
            $table->integer('status_pernikahan')->nullable();
            $table->float('bpjs', 10, 2)->nullable();
            $table->integer('bpjs_opsi')->nullable();
            $table->integer('bpjs_stat')->nullable();
            $table->date('bpjs_date')->nullable();
            $table->float('jamsostek', 10, 2)->nullable();
            $table->integer('jamsostek_opsi')->nullable();
            $table->integer('jamsostek_stat')->nullable();
            $table->date('jamsostek_date')->nullable();
            $table->float('pph')->nullable();
            $table->integer('pph_status')->nullable();
            $table->integer('is_active')->default(1);
            $table->integer('tabungan_kop_state')->nullable();
            $table->float('uang_transport', 12, 2);
            $table->float('uang_makan', 12, 2);
            $table->float('uang_asuransi', 12, 2);
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('fk_pegawai')->on('employees')->references('user_id')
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
        Schema::dropIfExists('employee_benefits');
    }
}
