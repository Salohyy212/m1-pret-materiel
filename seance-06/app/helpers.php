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

function chemin_courant(): string
{
    $chemin = Flight::request()->url ?: '/';

    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}
function afficher(
    string $nom,
    array $donnees = [],
    string $titre = ''
): void {
    $pageActive = str_starts_with(chemin_courant(), '/equipements')
        ? 'liste'
        : '';

    Flight::render($nom, $donnees + [
        'titre' => $titre,
        'pageActive' => $pageActive
    ], 'contenu');

    Flight::render('layout', [
        'titre' => $titre,
        'pageActive' => $pageActive,
        'contenu' => Flight::view()->get('contenu')
    ]);
}
function erreur(int $code, string $message): void
{
    Flight::response()->status($code);

    afficher('erreur', [
        'message' => $message
    ], 'Erreur ' . $code);

    Flight::stop();
}