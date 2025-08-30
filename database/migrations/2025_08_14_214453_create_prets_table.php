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
    Schema::create('prets', function (Blueprint $table) {
        $table->id('idPret');
        $table->unsignedBigInteger('idOuv');
        $table->unsignedBigInteger('idEtud');
        $table->date('date_emprunt');
        $table->date('date_retour')->nullable();
        $table->timestamps();

        $table->foreign('idOuv')->references('idOuv')->on('ouvrages')->onDelete('cascade');
        $table->foreign('idEtud')->references('idEtud')->on('etudiants')->onDelete('cascade');
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prets');
    }
};
