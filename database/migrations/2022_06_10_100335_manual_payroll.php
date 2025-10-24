<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ManualPayroll extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('payroll_manual', function (Blueprint $table) {
            $table->id();
            $table->integer('type')->default(1);
            $table->integer('employee_id')->nullable();
            $table->string('keterangan');
            $table->float('value',12,2)->default(0);
            $table->integer('is_active')->default(1);
            $table->date('month_periode')->nullable();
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
        Schema::dropIfExists('manual_payroll');
    }
}
