
<?php
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEmployeeTable extends Migration
{
    public function up()
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->increments('id');
            $table->string('Matricul')->unique();
            $table->string('name');
            $table->string('Prenom');
            $table->string('Genre');
            $table->date('Date_naissance');
            $table->date('Date_embauche');
            $table->string('Adresse');
            $table->string('N_tele');
            $table->string('Situation_Social');
            $table->string('CIN');
            $table->string('position');
            $table->unsignedInteger('id_chef')->nullable();
            $table->unsignedInteger('id_service');
            $table->foreign('id_chef')->references('id')->on('employees')->onDelete('set null');
            $table->foreign('id_service')->references('id')->on('services')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('employees');
    }
}
