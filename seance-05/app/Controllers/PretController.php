<?php

namespace App\Controllers;

use Flight;
use App\Models\Equipement;
use App\Models\Pret;
use RuntimeException;

class PretController
{
    public function formulaire(): void
    {
        $valeurs = [
            'emprunteur' => '',
            'email' => '',
            'equipement' => Flight::request()->query->equipement ?? '',
            'date_sortie' => '',
            'date_retour' => '',
            'remarques' => ''
        ];

        afficher_vue('formulaire', [
            'valeurs' => $valeurs,
            'erreurs' => [],
            'equipements' => Equipement::disponibles()
        ], 'Nouveau prêt');
    }

    public function enregistrer(): void
    {
        $donnees = Flight::request()->data;

        $valeurs = [
            'emprunteur' => $donnees->emprunteur ?? '',
            'email' => $donnees->email ?? '',
            'equipement' => $donnees->equipement ?? '',
            'date_sortie' => $donnees->date_sortie ?? '',
            'date_retour' => $donnees->date_retour ?? '',
            'remarques' => $donnees->remarques ?? ''
        ];

        $erreurs = Pret::valider($valeurs);

        if (empty($erreurs)) {
            try {
                $idEquipement = Pret::enregistrer($valeurs);

                if (session_status() === PHP_SESSION_ACTIVE) {
                    $_SESSION['message'] =
                        'Le prêt a été enregistré avec succès.';
                }

                Flight::redirect(url('/equipements/' . $idEquipement));
                return;
            } catch (RuntimeException $e) {
                $erreurs[] = $e->getMessage();
            } catch (\Throwable $e) {
                $erreurs[] =
                    "Une erreur est survenue lors de l'enregistrement du prêt.";
            }
        }

        afficher_vue('formulaire', [
            'valeurs' => $valeurs,
            'erreurs' => $erreurs,
            'equipements' => Equipement::disponibles()
        ], 'Nouveau prêt');
    }

    public function retour($id): void
    {
        try {
            $id = filter_var($id, FILTER_VALIDATE_INT);

            if ($id === false || $id <= 0) {
                Flight::halt(404, 'Identifiant de prêt invalide.');
                return;
            }

            $idEquipement = Pret::rendre($id);

            if (session_status() === PHP_SESSION_ACTIVE) {
                $_SESSION['message'] =
                    'Le matériel a été retourné avec succès.';
            }

            Flight::redirect(url('/equipements/' . $idEquipement));
        } catch (RuntimeException $e) {
            Flight::halt(400, $e->getMessage());
        } catch (\Throwable $e) {
            Flight::halt(
                500,
                'Une erreur est survenue lors du retour du matériel.'
            );
        }
    }
}