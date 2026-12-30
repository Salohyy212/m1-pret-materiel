<?php

namespace App\Core;

class Validateur
{
    public static function obligatoire(mixed $valeur): bool
    {
        return trim((string) $valeur) !== '';
    }

    public static function email(mixed $valeur): bool
    {
        return filter_var($valeur, FILTER_VALIDATE_EMAIL) !== false;
    }

    public static function date(mixed $valeur): bool
    {
        if (!is_string($valeur)) {
            return false;
        }

        $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $valeur);

        return $date !== false && $date->format('Y-m-d') === $valeur;
    }
}