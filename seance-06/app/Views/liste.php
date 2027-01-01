<div class="mb-4">
    <h1 class="fw-bold">Nos équipements</h1>
    <p class="text-secondary">
        Consultez la liste du matériel et sa disponibilité.
    </p>
</div>

<form method="get" action="<?= e(url('/equipements')) ?>" class="mb-4">
    <div class="input-group">
        <input type="search" name="q" class="form-control"
               placeholder="Rechercher un équipement..."
               value="<?= e($recherche) ?>"
        <button type="submit" class="btn btn-outline-primary">
            Rechercher
        </button>
    </div>
</form>

<div class="table-responsive">
    <table class="table table-striped table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th>Référence</th>
                <th>Désignation</th>
                <th>État</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            <?php if (empty($equipements)): ?>
                <tr>
                    <td colspan="4" class="text-center text-secondary">
                        Aucun équipement trouvé.
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($equipements as $eq): ?>
                    <tr>
                        <td><?= e($eq['reference']) ?></td>
                        <td><?= e($eq['designation']) ?></td>
                        <td>
                            <span class="badge <?= e(classe_etat($eq['etat'])) ?>">
                                <?= e($eq['etat']) ?>
                            </span>
                        </td>
                        <td>
                            <a class="btn btn-sm btn-outline-primary"
                               href="<?= e(url('/equipements/' . (int) $eq['id'])) ?>">
                                Voir
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
