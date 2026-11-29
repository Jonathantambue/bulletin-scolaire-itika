<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Saisie des Notes</h2>
        <p class="text-muted">Étape 1 : Choisir la classe</p>
    </div>

    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Sélectionnez une classe</h5>
        </div>
        <div class="card-body">
            <?php if (!empty($classes)): ?>
                <div class="list-group">
                    <?php foreach ($classes as $classe): ?>
                        <a href="<?= BASE_URL ?>admin/saisir_notes/<?= $classe['id'] ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            <div>
                                <strong class="d-block"><?= htmlspecialchars($classe['nom_classe']) ?></strong>
                                <small class="text-muted">Option : <?= htmlspecialchars($classe['nom_option'] ?? 'N/A') ?></small>
                            </div>
                            <span class="badge bg-primary rounded-pill">Saisir les notes</span>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="alert alert-warning">
                    Aucune classe trouvée. Veuillez d'abord ajouter des classes dans les 
                    <a href="<?= BASE_URL ?>admin/structures">Structures Scolaires</a>.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>