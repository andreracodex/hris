<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccidentTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('accident', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->time('time');
            $table->string('korban');
            $table->string('saksi');
            $table->string('corrective');
            $table->string('jabatan');
            $table->integer('umur')->nullable();
            $table->integer('department_id')->nullable();
            $table->string('lokasi');
            $table->text('kronologi');
            $table->string('injured');
            $table->string('placed');
            $table->integer('is_active')->default(1);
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
        Schema::dropIfExists('accident');
    }
}
