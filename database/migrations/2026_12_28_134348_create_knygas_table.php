<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('knygos', function (Blueprint $table) {
            $table->id();
            $table->string('pavadinimas');
            $table->string('autorius');
            $table->integer('metai');
            $table->decimal('kaina', 8, 2);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('knygos');
    }
};