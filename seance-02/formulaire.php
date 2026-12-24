
<?php
require __DIR__ . '/inc/db.php';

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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Vérification du nom
    if (trim($valeurs['emprunteur']) === '') {
        $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }

    // Vérification de l'e-mail
    if (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }

    // Vérification des dates obligatoires
    if ($valeurs['date_sortie'] === '' || $valeurs['date_retour'] === '') {
        $erreurs[] = "Les deux dates sont obligatoires.";
    }

    // Vérification de l'ordre des dates
    if (
        $valeurs['date_sortie'] !== '' &&
        $valeurs['date_retour'] !== '' &&
        $valeurs['date_retour'] < $valeurs['date_sortie']
    ) {
        $erreurs[] = "La date de retour ne peut pas être antérieure à la date de sortie.";
    }

    // Vérification de l'équipement choisi
    if ($valeurs['equipement'] === '') {
        $erreurs[] = "Veuillez choisir un équipement.";
    } else {
        $requete = $pdo->prepare("
            SELECT id
            FROM equipements
            WHERE id = :id AND etat = 'Disponible'
        ");

        $requete->execute([
            'id' => $valeurs['equipement']
        ]);

        if (!$requete->fetch()) {
            $erreurs[] = "L'équipement choisi n'est pas disponible.";
        }
    }

    // Enregistrement du prêt si aucune erreur
    if (empty($erreurs)) {
        $pdo->beginTransaction();

        try {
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
                'equipement_id' => $valeurs['equipement'],
                'emprunteur' => $valeurs['emprunteur'],
                'email' => $valeurs['email'],
                'date_sortie' => $valeurs['date_sortie'],
                'date_retour_prevue' => $valeurs['date_retour'],
                'remarques' => $valeurs['remarques']
            ]);

            $requete = $pdo->prepare("
                UPDATE equipements
                SET etat = 'Prêté'
                WHERE id = :id AND etat = 'Disponible'
            ");

            $requete->execute([
                'id' => $valeurs['equipement']
            ]);

            if ($requete->rowCount() !== 1) {
                throw new PDOException("L'équipement n'est plus disponible.");
            }

            $pdo->commit();

            header('Location: detail.php?id=' . (int) $valeurs['equipement']);
            exit;

        } catch (PDOException $e) {
            $pdo->rollBack();
            $erreurs[] = "Une erreur est survenue lors de l'enregistrement du prêt.";
        }
    }
}

// Récupération des équipements disponibles
$equipements = $pdo->query("
    SELECT *
    FROM equipements
    WHERE etat = 'Disponible'
    ORDER BY reference
")->fetchAll();

// Configuration de la page
$titrePage = 'Nouveau prêt';
$pageActive = 'formulaire';

include __DIR__ . '/inc/header.php';
?>

<div class="mb-4">
    <h1 class="fw-bold">Nouveau prêt</h1>
    <p class="text-secondary">
        Remplissez les informations ci-dessous pour enregistrer un prêt.
    </p>
</div>

<?php if (!empty($erreurs)): ?>
    <div class="alert alert-danger" role="alert">
        <strong>Veuillez corriger les erreurs suivantes :</strong>

        <ul class="mb-0">
            <?php foreach ($erreurs as $erreur): ?>
                <li><?= e($erreur) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form action="#" method="post" novalidate>

    <div class="mb-3">
        <label for="emprunteur" class="form-label">
            Nom de l'emprunteur
        </label>
        <input type="text" class="form-control"
               id="emprunteur" name="emprunteur"
               value="<?= e($valeurs['emprunteur']) ?>" required>
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">E-mail</label>
        <input type="email" class="form-control"
               id="email" name="email"
               value="<?= e($valeurs['email']) ?>" required>
    </div>

    <div class="mb-3">
        <label for="equipement" class="form-label">Équipement</label>
        <select class="form-select" id="equipement"
                name="equipement" required>
            <option value="">Choisir un équipement</option>

            <?php foreach ($equipements as $eq): ?>
                <option value="<?= (int) $eq['id'] ?>"
                    <?= (int) $valeurs['equipement'] === (int) $eq['id'] ? 'selected' : '' ?>>
                    <?= e($eq['reference']) ?> — <?= e($eq['designation']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="date_sortie" class="form-label">
                Date de sortie
            </label>
            <input type="date" class="form-control"
                   id="date_sortie" name="date_sortie"
                   value="<?= e($valeurs['date_sortie']) ?>" required>
        </div>

        <div class="col-md-6 mb-3">
            <label for="date_retour" class="form-label">
                Retour prévu
            </label>
            <input type="date" class="form-control"
                   id="date_retour" name="date_retour"
                   value="<?= e($valeurs['date_retour']) ?>" required>
        </div>
    </div>

    <div class="mb-4">
        <label for="remarques" class="form-label">Remarques</label>
        <textarea class="form-control" id="remarques"
                  name="remarques" rows="3"><?= e($valeurs['remarques']) ?></textarea>
    </div>

    <button type="submit" class="btn btn-primary">
        Enregistrer le prêt
    </button>

</form>

<?php include __DIR__ . '/inc/footer.php'; ?>
