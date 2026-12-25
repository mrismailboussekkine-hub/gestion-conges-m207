<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('historique_conge', function (Blueprint $table) {
            $table->integer('id_historique')->autoIncrement();
            $table->string('cin_employe', 8);
            $table->string('type_conge', 100);
            $table->decimal('nbj_conge', 5, 1);
            $table->date('date_deb_conge');
            $table->string('decision', 30)->nullable();
            $table->text('commentaire')->nullable();
            $table->dateTime('date_decision')->nullable();
            $table->string('cin_validateur', 8)->nullable();
            $table->integer('id_demande')->unique();
            $table->timestamps();

            $table->foreign('id_demande')->references('id_demande')->on('conge');
            $table->foreign('cin_validateur')->references('cin')->on('employe');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('historique_conge');
    }
};
