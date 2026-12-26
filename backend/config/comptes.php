<?php

// Mots de passe des comptes créés par DatabaseSeeder.
// Sur un PC, on les laisse vides : 123456 pour l'équipe et 12345678 pour Ismail.
return [
    'equipe' => env('COMPTES_PASSWORD'),
    'ismail' => env('ISMAIL_PASSWORD'),
];
