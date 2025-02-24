<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEntreprisesTable extends Migration
{
    public function up()
    {
        Schema::create('entreprises', function (Blueprint $table) {
            $table->increments('id');
            $table->string('libelle')->unique();
            $table->string('N_tele');
            $table->string('Raison_Social');
            $table->string('Siege');
            $table->string('Fix');
            $table->string('Id_Fiscale')->unique();
            $table->string('Register_commerce')->unique();
            $table->string('password');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('entreprises');
    }
}
