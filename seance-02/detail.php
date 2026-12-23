<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    http_response_code(404);
    exit('Équipement introuvable.');
}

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
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <title>DÃ©tail de l'Ã©quipement | PrÃªt de matÃ©riel</title>
</head>
<body>
    <header>
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container">
            <a class="navbar-brand fw-semibold" href="index.php">
                PrÃªt de matÃ©riel
            </a>

            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#menu"
                    aria-controls="menu"
                    aria-expanded="false"
                    aria-label="Ouvrir le menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="liste.php"
                    >Ã‰quipements</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="formulaire.php">
                    Nouveau prÃªt
                    </a>
                </li>
                </ul>
            </div>
            <button type="button" id="theme-toggle"
                class="btn btn-outline-warning" aria-label="Changer de thÃ¨me">
                <i class="bi bi-sun"></i>
            </button>
            </div>
        </nav>
    </header>

    <main class="container my-5">
    <a href="liste.php">Retour Ã  la liste</a>
    <section class = "card mt-3">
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
    <div>
        <h2>Historique des prÃªts</h2>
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
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            <?php endif; ?>
        </ul>
    </div>
    </main>
    <footer class="text-center text-secondary py-4 mt-5 border-top">
        <p class="mb-0">Â© 2026 ITUniversity Â· Gestion du matÃ©riel</p>
    </footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const bouton = document.getElementById("theme-toggle");
    const icone = bouton.querySelector("i");

    bouton.addEventListener("click", function() {
        const theme = document.documentElement.getAttribute("data-bs-theme");

        if (theme === "light") {
            document.documentElement.setAttribute("data-bs-theme", "dark");
            icone.classList.remove("bi-sun");
            icone.classList.add("bi-moon");
        } else {
            document.documentElement.setAttribute("data-bs-theme", "light");
            icone.classList.remove("bi-moon");
            icone.classList.add("bi-sun");
        }
    });
</script>
</body>
</html>



