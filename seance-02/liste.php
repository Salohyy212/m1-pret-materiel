<!DOCTYPE html>
<html lang="fr"  data-bs-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <title>Ã‰quipements | PrÃªt de matÃ©riel</title>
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
                    <a class="nav-link active" href="liste.php"
                    aria-current="page">Ã‰quipements</a>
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
    <div class="mb-4">
        <h1 class="fw-bold">Nos Ã©quipements</h1>
        <p class="text-secondary">
        Consultez la liste du matÃ©riel et sa disponibilitÃ©.
        </p>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
        <thead class="table-light">
            <tr>
            <th>RÃ©fÃ©rence</th>
            <th>DÃ©signation</th>
            <th>Ã‰tat</th>
            <th>Action</th>
            </tr>
        </thead>

        <tbody>
            <tr>
            <td>VP-001</td>
            <td>VidÃ©oprojecteur</td>
            <td>
                <span class="badge text-bg-success">Disponible</span>
            </td>
            <td>
                <a href="detail.php"
                class="btn btn-outline-primary btn-sm">Voir</a>
            </td>
            </tr>

            <tr>
            <td>VP-002</td>
            <td>Tableau blanc</td>
            <td>
                <span class="badge text-bg-warning">PrÃªtÃ©</span>
            </td>
            <td>
                <a href="detail.php"
                class="btn btn-outline-primary btn-sm">Voir</a>
            </td>
            </tr>

            <tr>
            <td>VP-003</td>
            <td>Imprimante</td>
            <td>
                <span class="badge text-bg-danger">En panne</span>
            </td>
            <td>
                <a href="detail.php"
                class="btn btn-outline-primary btn-sm">Voir</a>
            </td>
            </tr>

            <tr>
            <td>VP-004</td>
            <td>Ordinateur portable</td>
            <td>
                <span class="badge text-bg-success">Disponible</span>
            </td>
            <td>
                <a href="detail.php"
                class="btn btn-outline-primary btn-sm">Voir</a>
            </td>
            </tr>
        </tbody>
        </table>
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



