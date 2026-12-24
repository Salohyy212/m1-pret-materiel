
<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$q = $_GET['q'] ?? '';
$requete = $pdo->prepare(
    "SELECT * FROM equipements
     WHERE designation LIKE :recherche
     ORDER BY reference"
);

$requete->execute([
    'recherche' => '%' . $q . '%'
]);

$equipements = $requete->fetchAll();

// Configuration propre à cette page
$titrePage = 'Équipements';
$pageActive = 'liste';

// Inclusion de l'en-tête commun
include __DIR__ . '/inc/header.php';
?>

<div class="mb-4">
    <h1 class="fw-bold">Nos équipements</h1>
    <p class="text-secondary">
        Consultez la liste du matériel et sa disponibilité.
    </p>
</div>

<div class="table-responsive">
    <table class="table table-striped table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th>Référence</th>
                <th>Désignation</th>
                <th>État</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            <?php if (empty($equipements)): ?>
                <tr>
                    <td colspan="4" class="text-center text-secondary">
                        Aucun équipement
                    </td>
                </tr>
            <?php else: ?>

                <?php foreach ($equipements as $eq): ?>

                    <?php
                    if ($eq['etat'] === 'Disponible') {
                        $classe = 'text-bg-success';
                    } elseif ($eq['etat'] === 'Prêté') {
                        $classe = 'text-bg-warning';
                    } else {
                        $classe = 'text-bg-danger';
                    }
                    ?>

                    <tr>
                        <td><?= e($eq['reference']) ?></td>
                        <td><?= e($eq['designation']) ?></td>
                        <td>
                            <span class="badge <?= e($classe) ?>">
                                <?= e($eq['etat']) ?>
                            </span>
                        </td>
                        <td>
                            <a class="btn btn-sm btn-outline-primary"
                               href="detail.php?id=<?= (int) $eq['id'] ?>">
                                Voir
                            </a>
                        </td>
                    </tr>

                <?php endforeach; ?>

            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/inc/footer.php'; ?>
