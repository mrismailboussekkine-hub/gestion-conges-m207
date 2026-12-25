<?php

namespace Tests\Unit;

use App\Models\Conge;
use PHPUnit\Framework\TestCase;

// Test unitaire : calcul du nombre de jours, sans base de données
class CongeTest extends TestCase
{
    public function test_nombre_de_jours(): void
    {
        $this->assertSame(1, Conge::nombreDeJours('2027-01-10', '2027-01-10'));
        $this->assertSame(3, Conge::nombreDeJours('2027-01-10', '2027-01-12'));
        $this->assertSame(29, Conge::nombreDeJours('2028-02-01', '2028-02-29'));
    }

    public function test_jours_par_annee(): void
    {
        $conge = new Conge(['date_debut' => '2026-12-31', 'date_fin' => '2027-01-05']);

        $this->assertSame([2026 => 1, 2027 => 5], $conge->joursParAnnee());
        $this->assertSame(2, $conge->joursEntre('2027-01-04', '2027-01-31'));
        $this->assertSame(0, $conge->joursEntre('2027-02-01', '2027-02-28'));
    }
}
