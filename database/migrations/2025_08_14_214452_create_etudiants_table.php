<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  public function up()
{
    Schema::create('etudiants', function (Blueprint $table) {
        $table->id('idEtud');
        $table->string('nom', 100);
        $table->string('adresse', 150)->nullable();
        $table->string('universite', 50);
        $table->string('specialite', 100)->nullable();
        $table->integer('nbreEmprunts')->default(0);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('etudiants');
    }
};
