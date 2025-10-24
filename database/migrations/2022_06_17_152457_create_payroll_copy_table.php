<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePayrollCopyTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('payroll_copy', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('payroll_id');
            $table->integer('employee_id')->nullable();
            $table->integer('department_id')->nullable();
            $table->integer('benefit_id')->nullable();
            $table->integer('pinjaman_id')->nullable();
            $table->float('salary',12,2)->default(0);
            $table->float('amount',12,2)->default(0);
            $table->float('allowance',12,2)->default(0);
            $table->float('deduction',12,2)->default(0);
            $table->float('manual_deduction',12,2)->default(0);
            $table->float('manual_benefits',12,2)->default(0);
            $table->float('final_sallary',12,2)->default(0);
            $table->string('cost_center',12,2)->nullable();
            $table->float('koperasi',12,2)->default(0);
            $table->float('denda',12,2)->default(0);
            $table->float('perusahaan',12,2)->default(0);
            $table->float('pph',12,2)->default(0);
            $table->integer('payroll_stat')->default(1);
            $table->float('att_total',12,2)->default(0);
            $table->float('potongan_tunjangan',12,2)->default(0);
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('payroll_id')->on('payroll')->references('id')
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
        Schema::dropIfExists('payroll_copy');
    }
}
