<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePayrollMethodTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('payroll_method', function (Blueprint $table) {
            $table->id();
            $table->string('payroll_name');
            $table->string('faktor_nama')->nullable();
            $table->float('faktor_1')->nullable();
            $table->string('faktor_nama_2')->nullable();
            $table->float('faktor_2')->nullable();
            $table->string('faktor_nama_3')->nullable();
            $table->float('faktor_3')->nullable();
            $table->string('faktor_nama_4')->nullable();
            $table->float('faktor_4')->nullable();
            $table->string('faktor_nama_5')->nullable();
            $table->float('faktor_5')->nullable();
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
        Schema::dropIfExists('payroll_method');
    }
}
