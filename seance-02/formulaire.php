
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <title>Nouveau prÃªt | PrÃªt de matÃ©riel</title>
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
                    <a class="nav-link" href="liste.php">
                     Ã‰quipements
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="formulaire.php" aria-current="page">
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
        <div class="mb-4">
            <h1 class="fw-bold">Nouveau prÃªt</h1>
            <p class="text-secondary">
            Remplissez les informations ci-dessous pour enregistrer un prÃªt.
            </p>
        </div>

        <form action="#" method="post">

            <div class="mb-3">
            <label for="emprunteur" class="form-label">
                Nom de l'emprunteur
            </label>
            <input type="text" class="form-control"
                    id="emprunteur" name="emprunteur" required>
            </div>

            <div class="mb-3">
            <label for="email" class="form-label">E-mail</label>
            <input type="email" class="form-control"
                    id="email" name="email" required>
            </div>

            <div class="mb-3">
            <label for="equipement" class="form-label">Ã‰quipement</label>
            <select class="form-select" id="equipement"
                    name="equipement" required>
                <option value="">Choisir un Ã©quipement</option>
                <option value="VP-001">VidÃ©oprojecteur</option>
                <option value="VP-002">Tableau blanc</option>
                <option value="VP-003">Imprimante</option>
                <option value="VP-004">Ordinateur portable</option>
            </select>
            </div>

            <div class="row">
            <div class="col-md-6 mb-3">
                <label for="date_sortie" class="form-label">
                Date de sortie
                </label>
                <input type="date" class="form-control"
                    id="date_sortie" name="date_sortie" required>
            </div>

            <div class="col-md-6 mb-3">
                <label for="date_retour" class="form-label">
                Retour prÃ©vu
                </label>
                <input type="date" class="form-control"
                    id="date_retour" name="date_retour" required>
            </div>
            </div>

            <div class="mb-4">
            <label for="remarques" class="form-label">Remarques</label>
            <textarea class="form-control" id="remarques"
                        name="remarques" rows="3"></textarea>
            </div>

            <button type="submit" class="btn btn-primary">
            Enregistrer le prÃªt
            </button>

        </form>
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
