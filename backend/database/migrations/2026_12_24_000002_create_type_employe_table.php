<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('type_employe', function (Blueprint $table) {
            $table->integer('id_type_emp')->autoIncrement();
            $table->string('type_emp', 50);
            $table->decimal('nb_par_mois', 4, 1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('type_employe');
    }
};
