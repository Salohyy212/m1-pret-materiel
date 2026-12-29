<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;
use RuntimeException;

class PretController extends Controller
{
    public function formulaire(): void
    {
        $valeurs = [
            'emprunteur' => '',
            'email' => '',
            'equipement' => $this->request->get('equipement'),
            'date_sortie' => '',
            'date_retour' => '',
            'remarques' => ''
        ];

        $this->vue('formulaire', [
            'valeurs' => $valeurs,
            'erreurs' => [],
            'equipements' => Equipement::disponibles()
        ], 'Nouveau prêt');
    }

    public function enregistrer(): void
    {
        $valeurs = [
            'emprunteur' => $this->request->post('emprunteur'),
            'email' => $this->request->post('email'),
            'equipement' => $this->request->post('equipement'),
            'date_sortie' => $this->request->post('date_sortie'),
            'date_retour' => $this->request->post('date_retour'),
            'remarques' => $this->request->post('remarques')
        ];

        $erreurs = Pret::valider($valeurs);

        if (empty($erreurs)) {
            try {
                $idEquipement = Pret::enregistrer($valeurs);

                if (session_status() === PHP_SESSION_ACTIVE) {
                    $_SESSION['message'] =
                        'Le prêt a été enregistré avec succès.';
                }

                $this->rediriger('/equipements/' . $idEquipement);
            } catch (RuntimeException $e) {
                $erreurs[] = $e->getMessage();
            } catch (\Throwable $e) {
                $erreurs[] =
                    "Une erreur est survenue lors de l'enregistrement du prêt.";
            }
        }

        $this->vue('formulaire', [
            'valeurs' => $valeurs,
            'erreurs' => $erreurs,
            'equipements' => Equipement::disponibles()
        ], 'Nouveau prêt');
    }

    public function retour(int $id): void
    {
        try {
            $idEquipement = Pret::rendre($id);

            if ($idEquipement === false) {
                $this->erreur(404, 'Prêt introuvable.');
            }

            if (session_status() === PHP_SESSION_ACTIVE) {
                $_SESSION['message'] =
                    'Le matériel a été retourné avec succès.';
            }

            $this->rediriger('/equipements/' . $idEquipement);
        } catch (RuntimeException $e) {
            $this->erreur(400, $e->getMessage());
        } catch (\Throwable $e) {
            $this->erreur(
                500,
                'Une erreur est survenue lors du retour du matériel.'
            );
        }
    }
}