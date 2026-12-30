<?php

namespace App\Controllers;

use Flight;
use App\Models\Equipement;
use App\Models\Pret;

class EquipementController
{
    public function liste(): void
    {
        $recherche = trim((string) (Flight::request()->query->q ?? ''));
        $equipements = Equipement::tous($recherche);

        afficher_vue('liste', [
            'equipements' => $equipements,
            'recherche' => $recherche
        ], 'Équipements');
    }

    public function detail($id): void
    {
        $id = filter_var($id, FILTER_VALIDATE_INT);

        if ($id === false || $id <= 0) {
            Flight::halt(404, 'Identifiant invalide.');
            return;
        }

        $equipement = Equipement::trouver($id);

        if ($equipement === false) {
            Flight::halt(404, 'Équipement introuvable.');
            return;
        }

        $prets = Pret::deEquipement($id);

        afficher_vue('detail', [
            'equipement' => $equipement,
            'prets' => $prets
        ], 'Détail de l’équipement');
    }
}