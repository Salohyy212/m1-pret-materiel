
<?php

use App\Core\Database;
use App\Models\Equipement;
use App\Models\Pret;

// 1. Définir une base temporaire avant la configuration
define(
    'DB_FILE',
    sys_get_temp_dir() . '/pret-test-' . getmypid() . '.sqlite'
);

require dirname(__DIR__) . '/config/config.php';
require __DIR__ . '/../vendor/autoload.php';

$total = 0;
$echecs = 0;

// 2. Fonction de vérification
function verifier(bool $condition, string $message): void
{
    global $total, $echecs;

    $total++;

    if ($condition) {
        echo "OK : $message\n";
    } else {
        echo "ÉCHEC : $message\n";
        $echecs++;
    }
}

try {
    // 3. Créer la base temporaire avec schema.sql
    $pdo = new PDO('sqlite:' . DB_FILE);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $schema = file_get_contents(RACINE . '/schema.sql');

    if ($schema === false) {
        throw new RuntimeException('Impossible de lire schema.sql.');
    }

    $pdo->exec($schema);
    unset($pdo);

    echo "Base temporaire créée.\n\n";

    // 4. Tester le modèle Equipement
    verifier(
        count(Equipement::tous()) === 4,
        'Tous les équipements sans recherche'
    );

    verifier(
        count(Equipement::tous('VP-001')) === 1,
        'Recherche d’un équipement'
    );

    verifier(
        is_array(Equipement::trouver(1)),
        'Trouver un équipement existant'
    );

    verifier(
        Equipement::trouver(9999) === false,
        'Identifiant inexistant'
    );

    verifier(
        count(Equipement::disponibles()) === 2,
        'Liste des équipements disponibles'
    );

    // 5. Préparer les données d'un prêt
    $valeurs = [
        'emprunteur' => 'Test',
        'email' => 'test@example.com',
        'date_sortie' => '2026-12-29',
        'date_retour' => '2026-12-30',
        'equipement' => '3',
        'remarques' => 'Test automatisé',
    ];

    verifier(
        Pret::valider($valeurs) === [],
        'Validation d’un prêt correct'
    );

    $invalides = $valeurs;
    $invalides['email'] = 'adresse-invalide';

    verifier(
        Pret::valider($invalides) !== [],
        'Refus d’un e-mail invalide'
    );

    $longueDuree = $valeurs;
    $longueDuree['date_retour'] = '2027-01-13';

    verifier(
        Pret::valider($longueDuree) !== [],
        'Refus d’un prêt dépassant 14 jours'
    );

    $dejaPrete = $valeurs;
    $dejaPrete['equipement'] = '2';

    verifier(
        Pret::valider($dejaPrete) !== [],
        'Refus d’un équipement déjà prêté'
    );

    // 6. Enregistrer un prêt et vérifier l'état
    $idEquipement = Pret::enregistrer($valeurs);

    verifier(
        $idEquipement === 3
        && Equipement::trouver(3)['etat'] === 'Prêté',
        'Enregistrement du prêt et changement d’état'
    );

    // 7. Retrouver le prêt actif
    $historique = Pret::deEquipement(3);
    $pretActif = null;

    foreach ($historique as $pret) {
        if ($pret['date_retour_effective'] === null) {
            $pretActif = $pret;
            break;
        }
    }

    verifier(
        $pretActif !== null,
        'Retrouver le prêt actif'
    );

    // 8. Rendre l'équipement
    if ($pretActif !== null) {
        Pret::rendre((int) $pretActif['id']);

        verifier(
            Equipement::trouver(3)['etat'] === 'Disponible',
            'Retour à l’état Disponible'
        );
    }

} catch (Throwable $e) {
    echo "\nERREUR : " . $e->getMessage() . "\n";
    $echecs++;

} finally {
    // 9. Fermer la connexion et supprimer la base temporaire
    Database::fermer();

    if (file_exists(DB_FILE)) {
        unlink(DB_FILE);
    }
}

// 10. Résultat final
echo "\n";
echo "Vérifications : $total\n";
echo "Réussies : " . ($total - $echecs) . "\n";
echo "Échecs : $echecs\n";

exit($echecs === 0 ? 0 : 1);
