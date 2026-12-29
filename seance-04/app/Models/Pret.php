<?php

namespace App\Models;

use App\Core\Database;
use PDO;
use RuntimeException;

class Pret
{
    public static function deEquipement(int $id): array
    {
        $stmt = Database::connexion()->prepare(
            'SELECT * FROM prets
             WHERE equipement_id = :id
             ORDER BY date_sortie DESC'
        );

        $stmt->execute([':id' => $id]);

        return $stmt->fetchAll();
    }

    public static function valider(array $valeurs): array
    {
        $erreurs = [];

        if ($valeurs['emprunteur'] === '') {
            $erreurs[] = 'Le nom de l’emprunteur est obligatoire.';
        }

        if (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = 'Adresse e-mail invalide.';
        }

        if ($valeurs['date_sortie'] === '' || $valeurs['date_retour'] === '') {
            $erreurs[] = 'Les deux dates sont obligatoires.';
        } else {
            $dateSortie = \DateTimeImmutable::createFromFormat(
                '!Y-m-d',
                $valeurs['date_sortie']
            );

            $dateRetour = \DateTimeImmutable::createFromFormat(
                '!Y-m-d',
                $valeurs['date_retour']
            );

            if (
                $dateSortie === false
                || $dateRetour === false
                || $dateSortie->format('Y-m-d') !== $valeurs['date_sortie']
                || $dateRetour->format('Y-m-d') !== $valeurs['date_retour']
            ) {
                $erreurs[] = 'Format de date invalide.';
            } elseif ($dateRetour < $dateSortie) {
                $erreurs[] = 'La date de retour doit être postérieure à la date de sortie.';
            } elseif ($dateSortie->diff($dateRetour)->days > 14) {
                $erreurs[] = 'La durée du prêt ne peut pas dépasser 14 jours.';
            }
        }

        $idEquipement = filter_var(
            $valeurs['equipement'],
            FILTER_VALIDATE_INT
        );

        if ($idEquipement === false || $idEquipement <= 0) {
            $erreurs[] = 'Équipement invalide.';
        } else {
            $equipement = Equipement::trouver($idEquipement);

            if ($equipement === false) {
                $erreurs[] = 'Cet équipement n’existe pas.';
            } elseif ($equipement['etat'] !== 'Disponible') {
                $erreurs[] = 'Cet équipement n’est plus disponible.';
            }
        }

        return $erreurs;
    }

    public static function enregistrer(array $valeurs): int
    {
        $pdo = Database::connexion();
        $idEquipement = (int) $valeurs['equipement'];

        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare(
                "UPDATE equipements
                 SET etat = 'Prêté'
                 WHERE id = :id AND etat = 'Disponible'"
            );

            $stmt->execute([':id' => $idEquipement]);

            if ($stmt->rowCount() !== 1) {
                throw new RuntimeException(
                    'Cet équipement n’est plus disponible.'
                );
            }

            $stmt = $pdo->prepare(
                'INSERT INTO prets
                (equipement_id, emprunteur, email, date_sortie,
                 date_retour_prevue, remarques)
                VALUES
                (:equipement_id, :emprunteur, :email, :date_sortie,
                 :date_retour, :remarques)'
            );

            $stmt->execute([
                ':equipement_id' => $idEquipement,
                ':emprunteur' => $valeurs['emprunteur'],
                ':email' => $valeurs['email'],
                ':date_sortie' => $valeurs['date_sortie'],
                ':date_retour' => $valeurs['date_retour'],
                ':remarques' => $valeurs['remarques'],
            ]);

            $pdo->commit();

            return $idEquipement;
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            throw $e;
        }
    }

    public static function rendre(int $id): int
    {
        $pdo = Database::connexion();

        $stmt = $pdo->prepare(
            'SELECT equipement_id, date_retour_effective
             FROM prets WHERE id = :id'
        );

        $stmt->execute([':id' => $id]);
        $pret = $stmt->fetch();

        if ($pret === false) {
            throw new RuntimeException('Prêt introuvable.');
        }

        if ($pret['date_retour_effective'] !== null) {
            throw new RuntimeException('Ce prêt a déjà été rendu.');
        }

        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare(
                'UPDATE prets
                 SET date_retour_effective = :date
                 WHERE id = :id AND date_retour_effective IS NULL'
            );

            $stmt->execute([
                ':date' => date('Y-m-d'),
                ':id' => $id,
            ]);

            if ($stmt->rowCount() !== 1) {
                throw new RuntimeException('Le retour n’a pas pu être enregistré.');
            }

            $stmt = $pdo->prepare(
                "UPDATE equipements
                 SET etat = 'Disponible'
                 WHERE id = :id"
            );

            $stmt->execute([':id' => $pret['equipement_id']]);

            $pdo->commit();

            return (int) $pret['equipement_id'];
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            throw $e;
        }
    }
}
