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
            $table->integer('nbj')->nullable()->default(22);
            $table->integer('annee');
            $table->date('date_dernier_mise_a_jour')->nullable();
            $table->string('cin_employe', 8);
            $table->timestamps();

            $table->foreign('cin_employe')->references('cin')->on('employe');
            $table->unique(['cin_employe', 'annee']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('solde_conge');
    }
};
