<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBudgetTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('budget', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('fk_pegawai');
            $table->integer('fk_department')->nullable();
            $table->integer('fk_divisi')->nullable();
            $table->string('keterangan')->nullable();
            $table->dateTime('date_budget')->nullable();
            $table->float('hours_first',10,2)->default(0);
            $table->float('hours_two',10,2)->default(0);
            $table->integer('is_active')->default(1);
            $table->integer('type_budget')->default(0);
            $table->integer('status')->default(0);
            $table->float('sum_l1',12,2)->default(0);
            $table->float('sum_l2',12,2)->default(0);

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
        Schema::dropIfExists('budget');
    }
}
