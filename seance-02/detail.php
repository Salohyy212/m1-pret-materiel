
<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    http_response_code(404);
    exit('Équipement introuvable.');
}

// Récupération de l'équipement
$requete = $pdo->prepare("
    SELECT *
    FROM equipements
    WHERE id = :id
");

$requete->execute([
    'id' => $id
]);

$equipement = $requete->fetch();

if (!$equipement) {
    http_response_code(404);
    exit('Équipement introuvable.');
}

// Récupération de l'historique des prêts
$requete = $pdo->prepare("
    SELECT *
    FROM prets
    WHERE equipement_id = :equipement_id
    ORDER BY date_sortie DESC
");

$requete->execute([
    'equipement_id' => $id
]);

$prets = $requete->fetchAll();

// Configuration de la page
$titrePage = 'Détail de l’équipement';
$pageActive = 'liste';

include __DIR__ . '/inc/header.php';
?>

<a href="liste.php">Retour à la liste</a>

<section class="card mt-3">
    <div class="card-body">
        <h1 class="h4">
            <?= e($equipement['reference']) ?> ·
            <?= e($equipement['designation']) ?>
        </h1>

        <span class="badge bg-secondary">
            <?= e($equipement['etat']) ?>
        </span>

        <?php if ($equipement['etat'] === 'Disponible'): ?>
            <a href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>"
               class="btn btn-primary">
                Emprunter
            </a>
        <?php endif; ?>
    </div>
</section>

<div class="mt-4">
    <h2>Historique des prêts</h2>

    <ul class="list-group">
        <?php if (empty($prets)): ?>
            <li class="list-group-item">
                Aucun prêt enregistré pour cet équipement.
            </li>
        <?php else: ?>
            <?php foreach ($prets as $pret): ?>
                <li class="list-group-item">
                    <?= e($pret['emprunteur']) ?>
                    · <?= e($pret['date_sortie']) ?>
                    → <?= e($pret['date_retour_prevue']) ?>

                    <?php if ($pret['date_retour_effective'] !== null): ?>
                        · Retour effectif :
                        <?= e($pret['date_retour_effective']) ?>
                    <?php else: ?>
                        <form action="retour.php" method="POST" class="mt-2">
                            <input
                                type="hidden"
                                name="pret_id"
                                value="<?= (int) $pret['id'] ?>"
                            >
                            <button type="submit" class="btn btn-success btn-sm">
                                Enregistrer le retour
                            </button>
                        </form>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        <?php endif; ?>
    </ul>
</div>

<?php include __DIR__ . '/inc/footer.php'; ?>
