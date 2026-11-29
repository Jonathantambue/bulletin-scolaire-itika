<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2"><i class="fa-solid fa-sliders text-primary me-2"></i>Configuration & Paramètres</h1>
    </div>

    <div class="row g-4">
        <div class="col-12 col-lg-6">
            <div class="card border-0 bg-white shadow-sm rounded-3">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="card-title mb-0 fw-bold text-dark">
                        <i class="fa-solid fa-gear text-secondary me-2"></i>Variables Système & Seuils
                    </h5>
                </div>
                <div class="card-body">
                    <form action="<?= BASE_URL ?>admin/parametres" method="POST">
                        
                        <h6 class="text-primary fw-bold mb-3 border-bottom pb-1"><i class="fa-solid fa-school me-2"></i>Établissement</h6>
                        
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Année Scolaire Active (ID)</label>
                            <input type="text" name="annee_scolaire_active" class="form-control" value="<?php echo htmlspecialchars($data['configs']['annee_scolaire_active'] ?? ''); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Méthode de classement des Ex Æquo</label>
                            <select name="methode_classement" class="form-select">
                                <option value="standard" <?php echo ($data['configs']['methode_classement'] ?? '') === 'standard' ? 'selected' : ''; ?>>Standard (Partage de rang : 1er, 2e, 2e, 4e)</option>
                                <option value="successif" <?php echo ($data['configs']['methode_classement'] ?? '') === 'successif' ? 'selected' : ''; ?>>Successif sans saut (1er, 2e, 2e, 3e)</option>
                            </select>
                        </div>

                        <h6 class="text-warning fw-bold mt-4 mb-3 border-bottom pb-1"><i class="fa-solid fa-award me-2"></i>Seuils des Mentions (%)</h6>
                        
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label small text-muted">Excellent (≥)</label>
                                <input type="number" step="0.1" name="seuil_excellent" class="form-control text-center" value="<?php echo htmlspecialchars($data['configs']['seuil_excellent'] ?? '90'); ?>">
                            </div>
                            <div class="col-6">
                                <label class="form-label small text-muted">Très Bien (≥)</label>
                                <input type="number" step="0.1" name="seuil_tres_bien" class="form-control text-center" value="<?php echo htmlspecialchars($data['configs']['seuil_tres_bien'] ?? '80'); ?>">
                            </div>
                            <div class="col-6">
                                <label class="form-label small text-muted">Bien (≥)</label>
                                <input type="number" step="0.1" name="seuil_bien" class="form-control text-center" value="<?php echo htmlspecialchars($data['configs']['seuil_bien'] ?? '70'); ?>">
                            </div>
                            <div class="col-6">
                                <label class="form-label small text-muted">Assez Bien (≥)</label>
                                <input type="number" step="0.1" name="seuil_assez_bien" class="form-control text-center" value="<?php echo htmlspecialchars($data['configs']['seuil_assez_bien'] ?? '65'); ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label small text-muted">Passable (Seuil de réussite standard ≥)</label>
                                <input type="number" step="0.1" name="seuil_passable" class="form-control text-center" value="<?php echo htmlspecialchars($data['configs']['seuil_passable'] ?? '50'); ?>">
                            </div>
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-primary fw-bold">
                                <i class="fa-solid fa-floppy-disk me-2"></i>Enregistrer les paramètres
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="card border-0 bg-white shadow-sm rounded-3 mb-4">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 fw-bold text-dark">
                        <i class="fa-solid fa-database text-success me-2"></i>Sécurité de la Base de Données
                    </h5>
                    <a href="<?= BASE_URL ?>admin/sauvegarder" class="btn btn-sm btn-success fw-bold">
                        <i class="fa-solid fa-cloud-arrow-down me-1"></i> Sauvegarder .SQL
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th class="ps-3">Fichier SQL généré</th>
                                    <th>Date d'archivage</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($data['sauvegardes'])): ?>
                                    <tr>
                                        <td colspan="2" class="text-center py-4 text-muted">Aucune sauvegarde physique trouvée.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($data['sauvegardes'] as $save): ?>
                                        <tr>
                                            <td class="ps-3 font-monospace small text-dark">
                                                <i class="fa-solid fa-file-code text-danger me-2"></i><?php echo htmlspecialchars($save['nom_fichier']); ?>
                                            </td>
                                            <td class="text-secondary small fw-semibold">
                                                <?php echo date('d/m/Y à H:i:s', strtotime($save['date_sauvegarde'])); ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>