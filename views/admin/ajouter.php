<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white py-3">
            <h5 class="mb-0">Ajouter : <?= ucfirst(htmlspecialchars($type)) ?></h5>
        </div>
        <div class="card-body">
            <form action="<?= BASE_URL ?>admin/traitement_ajout" method="POST">
                <input type="hidden" name="type" value="<?= htmlspecialchars($type) ?>">
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Nom / Libellé</label>
                    <input type="text" name="nom" class="form-control" placeholder="Entrez le nom..." required>
                </div>

                <?php if ($type === 'classe'): ?>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Choisir l'Option</label>
                        <select name="option_id" class="form-select" required>
                            <option value="">Sélectionnez une option</option>
                            <?php 
                            // Récupération dynamique des options pour le menu déroulant
                            $optModel = class_exists('OptionEtude') ? new OptionEtude() : null;
                            $options = $optModel ? $optModel->getAll() : [];
                            foreach ($options as $option): ?>
                                <option value="<?= htmlspecialchars($option['id']) ?>">
                                    <?= htmlspecialchars($option['nom_option']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                <?php endif; ?>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4">Enregistrer</button>
                    <a href="<?= BASE_URL ?>admin/structures" class="btn btn-outline-secondary px-4">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</main>