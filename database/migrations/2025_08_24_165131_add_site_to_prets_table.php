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
    Schema::table('prets', function (Blueprint $table) {
        $table->string('site')->default('UAD'); // ou null si tu veux
    });
}

public function down()
{
    Schema::table('prets', function (Blueprint $table) {
        $table->dropColumn('site');
    });
}
};
