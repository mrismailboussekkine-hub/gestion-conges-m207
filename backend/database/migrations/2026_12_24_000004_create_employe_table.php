<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employe', function (Blueprint $table) {
            $table->string('cin', 8)->primary();
            $table->string('nom', 50);
            $table->string('prenom', 50);
            $table->string('responsable', 3)->default('non');
            $table->string('login', 50)->unique();
            $table->string('password');
            $table->string('adresse', 150)->nullable();
            $table->date('date_naiss')->nullable();
            $table->date('date_deb')->nullable();
            $table->string('nom_entite', 50)->nullable();
            $table->string('role', 30)->default('employe');
            $table->integer('id_service');
            $table->integer('id_type_emp');
            $table->timestamps();

            $table->foreign('id_service')->references('id_service')->on('service');
            $table->foreign('id_type_emp')->references('id_type_emp')->on('type_employe');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employe');
    }
};
