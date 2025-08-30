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
    Schema::create('ouvrages', function (Blueprint $table) {
        $table->id('idOuv');
        $table->string('titre', 200);
        $table->unsignedBigInteger('idAut')->nullable();
        $table->string('editeur', 100)->nullable();
        $table->year('annee')->nullable();
        $table->string('domaine', 100)->nullable();
        $table->integer('stock')->default(0);
        $table->string('site', 50);
        $table->timestamps();

        $table->foreign('idAut')->references('idAut')->on('auteurs')->onDelete('set null');
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ouvrages');
    }
};
