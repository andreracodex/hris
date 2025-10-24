<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSettingsFingerTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('settings_finger', function (Blueprint $table) {
            $table->id();
            $table->string('ip')->nullable();
            $table->string('port')->nullable();
            $table->string('TerminalID')->default(1);
            $table->string('user_finger')->nullable();
            $table->string('password')->nullable();
            $table->string('keterangan')->nullable();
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
        Schema::dropIfExists('settings_finger');
    }
}
