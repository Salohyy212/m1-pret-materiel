<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr"  data-bs-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <title>Équipements | Prêt de matériel</title>
</head>
<body>
    <header>
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container">
            <a class="navbar-brand fw-semibold" href="index.php">
                Prêt de matériel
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
                    <a class="nav-link active" href="liste.php"
                    aria-current="page">Équipements</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="formulaire.php">
                    Nouveau prêt
                    </a>
                </li>
                </ul>
            </div>
            <button type="button" id="theme-toggle"
                class="btn btn-outline-warning" aria-label="Changer de thème">
                <i class="bi bi-sun"></i>
            </button>
            </div>

        </nav>
    </header>

    <main class="container my-5">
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
    </main>
    <footer class="text-center text-secondary py-4 mt-5 border-top">
        <p class="mb-0">© 2026 ITUniversity · Gestion du matériel</p>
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



