<?php

function e(mixed $valeur): string
{
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
}

function classe_etat(string $etat): string
{
    return match ($etat) {
        'Disponible' => 'text-bg-success',
        'Prêté' => 'text-bg-warning',
        default => 'text-bg-danger',
    };
}

function url(string $chemin): string
{
    return '/' . ltrim($chemin, '/');
}

function vue(string $gabarit, array $donnees, string $titre): void
{
    $fichier = RACINE . '/templates/' . $gabarit . '.php';

    $chemin = chemin_courant();
    $pageActive = str_starts_with($chemin, '/equipements')
        ? 'liste'
        : ($chemin === '/prets/nouveau' ? 'formulaire' : '');

    extract($donnees, EXTR_SKIP);

    ob_start();
    require $fichier;
    $contenu = ob_get_clean();

    require RACINE . '/templates/layout.php';
}

function rediriger(string $chemin): void
{
    header('Location: ' . url($chemin));
    exit;
}

function erreur(int $code, string $message): void
{
    http_response_code($code);
    vue('erreur', ['message' => $message], 'Erreur ' . $code);
    exit;
}

function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';

    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}