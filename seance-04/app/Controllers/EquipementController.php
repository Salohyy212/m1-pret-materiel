<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class EquipementController extends Controller
{
    public function liste(): void
    {
        $q = $this->request->get('q');

        $equipements = Equipement::tous($q);

        $this->vue('liste', [
            'equipements' => $equipements,
            'q' => $q
        ], 'Équipements');
    }

    public function detail(int $id): void
    {
        $equipement = Equipement::trouver($id);

        if (!$equipement) {
            $this->erreur(404, 'Équipement introuvable.');
        }

        $prets = Pret::deEquipement($id);

        $this->vue('detail', [
            'equipement' => $equipement,
            'prets' => $prets
        ], 'Détail de l’équipement');
    }
}