<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conge', function (Blueprint $table) {
            $table->integer('id_demande')->autoIncrement();
            $table->integer('nbj_dem');
            $table->date('date_debut');
            $table->date('date_fin');
            $table->text('motif')->nullable();
            $table->string('piece_justificative')->nullable();
            $table->string('statut', 30)->nullable()->default('En attente');
            $table->string('cin_employe', 8);
            $table->integer('id_type');
            $table->timestamps();

            $table->foreign('cin_employe')->references('cin')->on('employe');
            $table->foreign('id_type')->references('id_type')->on('type_conge');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conge');
    }
};
