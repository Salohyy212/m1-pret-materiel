<?php

namespace App\Core;

class Controller
{
    protected Request $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    protected function vue(
        string $nom,
        array $donnees = [],
        string $titre = ''
    ): void {
        $fichier = RACINE . '/app/Views/' . $nom . '.php';
        $layout = RACINE . '/app/Views/layout.php';

        if (!is_file($fichier)) {
            throw new \Exception("La vue '$nom' est introuvable.");
        }

        extract($donnees, EXTR_SKIP);

        $pageActive = str_starts_with($this->request->chemin(), '/equipements')
            ? 'liste'
            : ($this->request->chemin() === '/prets/nouveau' ? 'formulaire' : '');

        ob_start();
        require $fichier;
        $contenu = ob_get_clean();

        require $layout;
    }

    protected function rediriger(string $url): void
    {
        header('Location: ' . url($url));
        exit;
    }

    public function erreur(int $code, string $message): void
    {
        http_response_code($code);
        $this->vue('erreur', ['message' => $message], 'Erreur ' . $code);
        exit;
    }
}