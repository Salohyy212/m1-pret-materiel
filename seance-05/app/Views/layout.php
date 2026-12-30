<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre) ?> | <?= e(NOM_APPLICATION) ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= e(url('/css/style.css')) ?>" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="<?= e(url('/')) ?>">
                <?= e(NOM_APPLICATION) ?>
            </a>

            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse" data-bs-target="#navigation"
                    aria-controls="navigation" aria-expanded="false"
                    aria-label="Afficher la navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navigation">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link <?= $pageActive === 'liste' ? 'active' : '' ?>"
                           href="<?= e(url('/equipements')) ?>">
                            Équipements
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $pageActive === 'formulaire' ? 'active' : '' ?>"
                           href="<?= e(url('/prets/nouveau')) ?>">
                            Nouveau prêt
                        </a>
                    </li>
                </ul>

                <button class="btn btn-outline-light btn-sm" id="theme-toggle"
                        type="button" aria-label="Changer de thème">
                    <i class="bi bi-moon-stars" id="theme-icon"></i>
                </button>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-success" role="alert">
                <?= e($_SESSION['message']) ?>
            </div>
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>
        <?= $contenu ?>
    </main>

    <footer class="container py-3 text-center text-muted">
        <small>© 2026 ITUniversity · Gestion du matériel</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const boutonTheme = document.getElementById('theme-toggle');
        const iconeTheme = document.getElementById('theme-icon');

        boutonTheme.addEventListener('click', () => {
            const themeActuel = document.documentElement.getAttribute('data-bs-theme');
            const nouveauTheme = themeActuel === 'dark' ? 'light' : 'dark';

            document.documentElement.setAttribute('data-bs-theme', nouveauTheme);

            iconeTheme.className = nouveauTheme === 'dark'
                ? 'bi bi-sun'
                : 'bi bi-moon-stars';
        });
    </script>
</body>
</html>
