<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('solde_conge', function (Blueprint $table) {
            $table->integer('id_solde')->autoIncrement();
            $table->decimal('nbj', 5, 1)->default(0);
            $table->date('DateDernier_Mise_Jour')->nullable();
            $table->integer('annee');
            $table->string('cin_employe', 8);
            $table->integer('id_type');
            $table->timestamps();

            $table->foreign('cin_employe')->references('cin')->on('employe');
            $table->foreign('id_type')->references('id_type')->on('type_conge');
            $table->unique(['cin_employe', 'id_type', 'annee']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('solde_conge');
    }
};
