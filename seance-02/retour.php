<?php
require __DIR__ . '/inc/db.php';
$pdo = connecter();
// Vérifier que la requête utilise POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Méthode non autorisée.');
}

// Récupérer et vérifier l'identifiant du prêt
$pretId = filter_input(INPUT_POST, 'pret_id', FILTER_VALIDATE_INT);

if (!$pretId || $pretId <= 0) {
    http_response_code(400);
    exit('Identifiant du prêt invalide.');
}

// Vérifier que le prêt existe
$requete = $pdo->prepare(
    "SELECT id, equipement_id, date_retour_effective
     FROM prets
     WHERE id = :id"
);

$requete->execute([
    'id' => $pretId
]);

$pret = $requete->fetch();

if (!$pret) {
    http_response_code(404);
    exit('Prêt introuvable.');
}

// Vérifier que le prêt n'a pas déjà été retourné
if ($pret['date_retour_effective'] !== null) {
    http_response_code(400);
    exit('Ce prêt a déjà été retourné.');
}

// Enregistrer le retour dans une transaction
$pdo->beginTransaction();

try {
    // Enregistrer la date de retour effective
    $requete = $pdo->prepare(
        "UPDATE prets
         SET date_retour_effective = :date_retour
         WHERE id = :id"
    );

    $requete->execute([
        'date_retour' => date('Y-m-d'),
        'id' => $pretId
    ]);

    // Remettre l'équipement à l'état disponible
    $requete = $pdo->prepare(
        "UPDATE equipements
         SET etat = 'Disponible'
         WHERE id = :id"
    );

    $requete->execute([
        'id' => $pret['equipement_id']
    ]);

    // Valider les modifications
    $pdo->commit();

} catch (Throwable $e) {
    $pdo->rollBack();
    throw $e;
}

// Retourner à la page de détail
header('Location: detail.php?id=' . (int) $pret['equipement_id']);
exit;