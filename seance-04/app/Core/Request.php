<?php

namespace App\Core;

class Request
{
    public function methode(): string
    {
        return $_SERVER['REQUEST_METHOD'] ?? 'GET';
    }
    public function chemin(): string
    {
        $chemin = $_SERVER['REQUEST_URI'] ?? '/';
        $chemin = parse_url($chemin, PHP_URL_PATH);
        return rtrim($chemin ?: '/', '/') ?: '/';
    }
    public function get(string $cle): string
    {
        return trim( $_GET[$cle] ?? '');
    }
    public function post(string $cle): string
    {
        return trim( $_POST[$cle] ?? '');
    }
}