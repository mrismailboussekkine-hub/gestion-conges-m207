<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

// Change le compte d'Ismail dans les bases déjà installées, sans effacer les demandes
return new class extends Migration
{
    public function up(): void
    {
        DB::table('employe')->where('login', 'ismail.bouskine')->update([
            'nom' => 'Boussekkine',
            'login' => 'ismail.boussekkine',
            'password' => Hash::make('12345678'),
            'role' => 'admin',
        ]);
    }

    public function down(): void
    {
        DB::table('employe')->where('login', 'ismail.boussekkine')->update([
            'nom' => 'Bouskine',
            'login' => 'ismail.bouskine',
            'password' => Hash::make('123456'),
            'role' => 'employe',
        ]);
    }
};
