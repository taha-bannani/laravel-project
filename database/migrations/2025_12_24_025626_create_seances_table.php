<?php
// database/migrations/xxxx_create_seances_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seances', function (Blueprint $table) {
            $table->id();
            $table->date('jour');
            $table->time('heure_debut');
            $table->time('heure_fin');
            $table->foreignId('id_module')->references('id')->on('modules');
            $table->foreignId('id_professeur')->references('id')->on('professeurs');
            $table->foreignId('id_groupe')->references('id')->on('groupes');
            $table->foreignId('id_salle')->references('id')->on('salles');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seances');
    }
};