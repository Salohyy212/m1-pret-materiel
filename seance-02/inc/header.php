<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <title><?= e($titrePage) ?> | Prêt de matériel</title>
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
                            <a class="nav-link <?= $pageActive === 'liste' ? 'active' : '' ?>"
                               href="liste.php"
                               <?= $pageActive === 'liste' ? 'aria-current="page"' : '' ?>>
                                Équipements
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $pageActive === 'formulaire' ? 'active' : '' ?>"
                               href="formulaire.php"
                               <?= $pageActive === 'formulaire' ? 'aria-current="page"' : '' ?>>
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