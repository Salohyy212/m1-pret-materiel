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

        afficher('liste', [
            'equipements' => $equipements,
            'recherche' => $recherche
        ], 'Équipements');
    }

    public function detail($id): void
    {
        $id = filter_var($id, FILTER_VALIDATE_INT);

        if ($id === false || $id <= 0) {
        Flight::response()->status(404);

        afficher('erreur', [
            'message' => 'Identifiant invalide.'
        ], 'Erreur 404');

        return;
        }
        $equipement = Equipement::trouver($id);

        if ($equipement === false) {
            Flight::response()->status(404);

            afficher('erreur', [
                'message' => 'Équipement introuvable.'
            ], 'Erreur 404');

            return;
        }

        $prets = Pret::deEquipement($id);

        afficher('detail', [
            'equipement' => $equipement,
            'prets' => $prets
        ], 'Détail de l’équipement');
    }
    public function apiListe(): void
    {
        Flight::json(Equipement::tous());
    }

    public function apiDetail($id): void
    {
        $id = filter_var($id, FILTER_VALIDATE_INT);

        if ($id === false || $id <= 0) {
            Flight::json([
                'message' => 'Identifiant invalide.'
            ], 404);

            return;
        }

        $equipement = Equipement::trouver($id);

        if ($equipement === false) {
            Flight::json([
                'message' => 'Équipement introuvable.'
            ], 404);

            return;
        }

        Flight::json($equipement);
    }
}