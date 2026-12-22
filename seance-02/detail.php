<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <title>Détail de l'équipement | Prêt de matériel</title>
</head>
<body>
    <header>
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container">
            <a class="navbar-brand fw-semibold" href="index.html">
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
                    <a class="nav-link" href="liste.html"
                    >Équipements</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="formulaire.html">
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
    <a href="liste.html">Retour à la liste</a>
    <section class = "card mt-3">
        <div class="card-body">
            <h1 class ="h4">VP-001 · Vidéoprojecteur</h1>
            <span class="badge bg-success">Disponible</span>
            <p>Salle B12 · acheté en 2023</p>
            <a href="formulaire.html" class="btn btn-primary">Emprunter</a>
        </div>
    </section>
    <div>
        <h2>Historique des prêts</h2>
        <ul class="list-group">
            <li class="list-group-item">Rakoto · 12/11 → 14/11</li>
            <li class="list-group-item">Rasoa · 03/11 → 05/11</li>
        </ul>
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


