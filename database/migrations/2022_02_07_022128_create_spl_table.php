<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSplTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('spl', function (Blueprint $table) {
            $table->id();
            $table->date('spl_create_date')->nullable();
            $table->time('spl_start')->nullable();
            $table->time('spl_end')->nullable();
            $table->integer('kabag_br_code')->nullable();
            $table->timestamp('kabag_aproved_date')->nullable();
            $table->integer('manager_br_code')->nullable();
            $table->timestamp('manager_aproved_date')->nullable();
            $table->integer('personalia_br_code')->nullable();
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->integer('employee_id')->nullable();
            $table->integer('division_id')->nullable();
            $table->integer('jumlah_jam')->nullable();
            $table->integer('type_lembur')->nullable();
            $table->string('keterangan')->nullable();
            $table->integer('spl_status')->default(0);
            $table->integer('is_active')->default(1);
            $table->float('amount',12,2)->nullable();
            $table->integer('spl_option')->default(0);
            $table->integer('l1')->nullable();
            $table->integer('l2')->nullable();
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
        Schema::dropIfExists('spl');
    }
}
