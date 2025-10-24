<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateKalenderKerjaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('kalender_kerja', function (Blueprint $table) {
            $table->id();
            $table->string('head');
            $table->integer('status');
            $table->integer('all_day')->default(1);
            $table->date('kalender_date');
            $table->string('keterangan')->nullable();
            $table->integer('finger_id')->nullable();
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
        Schema::dropIfExists('kalender_kerja');
    }
}
