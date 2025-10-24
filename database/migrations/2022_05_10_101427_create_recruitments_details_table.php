<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRecruitmentsDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('recruitments_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('recruit_id');
            $table->string('company_name');
            $table->date('working_period_start')->nullable();
            $table->date('working_period_end')->nullable();
            $table->string('duties');
            $table->text('duties_explanation');
            $table->string('suppervisor');
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('recruit_id')->on('recruitments')->references('id')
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
        Schema::dropIfExists('recruitments_details');
    }
}
