<?php

function action_accueil(): void
{
    vue('accueil', [], 'Accueil');
}

function action_liste(): void
{
    $pdo = connecter();
    $q = trim($_GET['q'] ?? '');

    if ($q !== '') {
        $requete = $pdo->prepare("
            SELECT *
            FROM equipements
            WHERE designation LIKE :recherche
               OR reference LIKE :recherche
            ORDER BY reference
        ");
        $requete->execute(['recherche' => '%' . $q . '%']);
        $equipements = $requete->fetchAll();
    } else {
        $equipements = $pdo->query("
            SELECT *
            FROM equipements
            ORDER BY reference
        ")->fetchAll();
    }

    vue('liste', [
        'equipements' => $equipements,
        'q' => $q
    ], 'Équipements');
}

function action_detail(int $id): void
{
    $pdo = connecter();

    $requete = $pdo->prepare("
        SELECT *
        FROM equipements
        WHERE id = :id
    ");
    $requete->execute(['id' => $id]);
    $equipement = $requete->fetch();

    if (!$equipement) {
        erreur(404, 'Équipement introuvable.');
    }

    $requete = $pdo->prepare("
        SELECT *
        FROM prets
        WHERE equipement_id = :id
        ORDER BY date_sortie DESC
    ");
    $requete->execute(['id' => $id]);
    $prets = $requete->fetchAll();

    vue('detail', [
        'equipement' => $equipement,
        'prets' => $prets
    ], 'Détail de l’équipement');
}

function afficher_formulaire(bool $soumission): void
{
    $pdo = connecter();

    $valeurs = [
        'emprunteur' => $_POST['emprunteur'] ?? '',
        'email' => $_POST['email'] ?? '',
        'equipement' => $_POST['equipement'] ?? $_GET['equipement'] ?? '',
        'date_sortie' => $_POST['date_sortie'] ?? '',
        'date_retour' => $_POST['date_retour'] ?? '',
        'remarques' => $_POST['remarques'] ?? ''
    ];

    $erreurs = [];

    if ($soumission) {
        if (trim($valeurs['emprunteur']) === '') {
            $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
        }

        if (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = "L'adresse e-mail n'est pas valide.";
        }

        if ($valeurs['date_sortie'] === '' || $valeurs['date_retour'] === '') {
            $erreurs[] = 'Les deux dates sont obligatoires.';
        }

        if (
            $valeurs['date_sortie'] !== '' &&
            $valeurs['date_retour'] !== '' &&
            $valeurs['date_retour'] < $valeurs['date_sortie']
        ) {
            $erreurs[] = 'La date de retour ne peut pas être antérieure à la date de sortie.';
        }

        $idEquipement = filter_var($valeurs['equipement'], FILTER_VALIDATE_INT);

        if (!$idEquipement || $idEquipement < 1) {
            $erreurs[] = 'Veuillez choisir un équipement valide.';
        } else {
            $requete = $pdo->prepare("
                SELECT id
                FROM equipements
                WHERE id = :id AND etat = 'Disponible'
            ");
            $requete->execute(['id' => $idEquipement]);

            if (!$requete->fetch()) {
                $erreurs[] = "L'équipement choisi n'est pas disponible.";
            }
        }

        if (empty($erreurs)) {
            try {
                $pdo->beginTransaction();

                $requete = $pdo->prepare("
                    UPDATE equipements
                    SET etat = 'Prêté'
                    WHERE id = :id AND etat = 'Disponible'
                ");
                $requete->execute(['id' => $idEquipement]);

                if ($requete->rowCount() !== 1) {
                    throw new PDOException("L'équipement n'est plus disponible.");
                }

                $requete = $pdo->prepare("
                    INSERT INTO prets (
                        equipement_id,
                        emprunteur,
                        email,
                        date_sortie,
                        date_retour_prevue,
                        remarques
                    ) VALUES (
                        :equipement_id,
                        :emprunteur,
                        :email,
                        :date_sortie,
                        :date_retour_prevue,
                        :remarques
                    )
                ");

                $requete->execute([
                    'equipement_id' => $idEquipement,
                    'emprunteur' => trim($valeurs['emprunteur']),
                    'email' => $valeurs['email'],
                    'date_sortie' => $valeurs['date_sortie'],
                    'date_retour_prevue' => $valeurs['date_retour'],
                    'remarques' => $valeurs['remarques']
                ]);

                $pdo->commit();
                $_SESSION['message'] = 'Le prêt a été enregistré avec succès.';
                rediriger('/equipements/' . $idEquipement);
            } catch (PDOException $e) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }

                $erreurs[] = "Une erreur est survenue lors de l'enregistrement du prêt.";
            }
        }
    }

    $equipements = $pdo->query("
        SELECT *
        FROM equipements
        WHERE etat = 'Disponible'
        ORDER BY reference
    ")->fetchAll();

    vue('formulaire', [
        'valeurs' => $valeurs,
        'erreurs' => $erreurs,
        'equipements' => $equipements
    ], 'Nouveau prêt');
}

function action_formulaire(): void
{
    afficher_formulaire(false);
}

function action_enregistrer(): void
{
    afficher_formulaire(true);
}

function action_retour(int $id): void
{
    $pdo = connecter();

    $requete = $pdo->prepare("
        SELECT id, equipement_id, date_retour_effective
        FROM prets
        WHERE id = :id
    ");
    $requete->execute(['id' => $id]);
    $pret = $requete->fetch();

    if (!$pret) {
        erreur(404, 'Prêt introuvable.');
    }

    if ($pret['date_retour_effective'] !== null) {
        erreur(400, 'Ce prêt a déjà été retourné.');
    }

    try {
        $pdo->beginTransaction();

        $requete = $pdo->prepare("
            UPDATE prets
            SET date_retour_effective = :date_retour
            WHERE id = :id AND date_retour_effective IS NULL
        ");
        $requete->execute([
            'date_retour' => date('Y-m-d'),
            'id' => $id
        ]);

        if ($requete->rowCount() !== 1) {
            throw new PDOException('Le prêt a déjà été retourné.');
        }

        $requete = $pdo->prepare("
            UPDATE equipements
            SET etat = 'Disponible'
            WHERE id = :id
        ");
        $requete->execute(['id' => $pret['equipement_id']]);

        $pdo->commit();
        $_SESSION['message'] = 'Le matériel a été retourné avec succès.';
        rediriger('/equipements/' . (int) $pret['equipement_id']);
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        erreur(500, 'Une erreur est survenue lors du retour du matériel.');
    }
}