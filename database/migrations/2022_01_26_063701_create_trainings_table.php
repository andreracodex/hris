<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTrainingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('trainings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('training_cat_id');
            $table->string('nama_training')->nullable();
            $table->string('created_by')->nullable();
            $table->integer('training_option')->nullable();
            $table->string('nama_trainer')->nullable();
            $table->dateTime('tgl_pelaksanaan')->nullable();
            $table->dateTime('tgl_selesai')->nullable();
            $table->integer('is_active')->default(1);
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('training_cat_id')->on('training_category')->references('id')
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
        Schema::dropIfExists('trainings');
    }
}
