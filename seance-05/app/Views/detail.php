<a href="<?= e(url('/equipements')) ?>">Retour à la liste</a>

<section class="card mt-3">
    <div class="card-body">
        <h1 class="h4">
            <?= e($equipement['reference']) ?> ·
            <?= e($equipement['designation']) ?>
        </h1>

        <span class="badge <?= e(classe_etat($equipement['etat'])) ?>">
            <?= e($equipement['etat']) ?>
        </span>

        <?php if ($equipement['etat'] === 'Disponible'): ?>
            <a href="<?= e(url('/prets/nouveau?equipement=' . (int) $equipement['id'])) ?>"
               class="btn btn-primary">
                Emprunter
            </a>
        <?php endif; ?>
    </div>
</section>

<div class="mt-4">
    <h2>Historique des prêts</h2>

    <ul class="list-group">
        <?php if (empty($prets)): ?>
            <li class="list-group-item">
                Aucun prêt enregistré pour cet équipement.
            </li>
        <?php else: ?>
            <?php foreach ($prets as $pret): ?>
                <li class="list-group-item">
                    <?= e($pret['emprunteur']) ?>
                    · <?= e($pret['date_sortie']) ?>
                    → <?= e($pret['date_retour_prevue']) ?>

                    <?php if ($pret['date_retour_effective'] !== null): ?>
                        · Retour effectif :
                        <?= e($pret['date_retour_effective']) ?>
                    <?php else: ?>
                        <form
                            action="<?= e(url('/prets/' . (int) $pret['id'] . '/retour')) ?>"
                            method="POST"
                            class="mt-2">
                            <button type="submit" class="btn btn-success btn-sm">
                                Enregistrer le retour
                            </button>
                        </form>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        <?php endif; ?>
    </ul>
</div>