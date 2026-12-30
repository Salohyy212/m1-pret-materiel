<?php

namespace App\Core;

class Router
{
    private array $routes;

    public function __construct(array $routes)
    {
        $this->routes = $routes;
    }

    public function repartir(Request $request): void
    {
        $chemin = $request->chemin();
        $methode = $request->methode();
        $cheminConnu = false;

        foreach ($this->routes as [$methodeRoute, $motif, $action]) {

            if (preg_match($motif, $chemin, $parametres) !== 1) {
                continue;
            }

            $cheminConnu = true;

            if ($methodeRoute !== $methode) {
                continue;
            }

            array_shift($parametres);

            [$classe, $methodeControleur] = $action;

            $controleur = new $classe($request);

            $controleur->$methodeControleur(
                ...array_map('intval', $parametres)
            );

            return;
        }

        $controleur = new Controller($request);

        if ($cheminConnu) {
            $controleur->erreur(
                405,
                'Méthode non autorisée pour cette adresse.'
            );
        }

        $controleur->erreur(404, 'Page introuvable.');
    }
}