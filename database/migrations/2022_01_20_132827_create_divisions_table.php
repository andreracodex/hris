<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDivisionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('divisions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('department_id');
            $table->string('nama_divisions')->nullable();
            $table->string('cost_center_code')->nullable();
            $table->string('created_by')->nullable();
            $table->integer('is_active')->default(1);
            $table->integer('group_pm')->default(1);
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('department_id')->on('departments')->references('id')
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
        Schema::dropIfExists('divisions');
    }
}
