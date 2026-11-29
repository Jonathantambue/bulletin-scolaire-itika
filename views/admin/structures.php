<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2"><i class="fa-solid fa-sitemap text-info me-2"></i>Structures Scolaires</h1>
        <button class="btn btn-sm btn-outline-primary shadow-sm" onclick="window.print()">
            <i class="fa-solid fa-print me-1"></i> Imprimer
        </button>
    </div>

    <div class="row g-4">
        <!-- Colonne de gauche : Années, Options et NOUVEL AJOUT DE BRANCHE -->
        <div class="col-12 col-lg-5">
            <!-- Années Scolaires -->
            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h6 class="card-title mb-0 fw-bold"><i class="fa-solid fa-calendar-days text-primary me-2"></i>Années</h6>
                    <a href="<?= BASE_URL ?>admin/ajouter/annee" class="btn btn-sm btn-primary py-0"><i class="fa-solid fa-plus"></i></a>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light"><tr><th class="ps-3">Libellé</th><th class="text-center">Statut</th></tr></thead>
                        <tbody>
                            <?php if (!empty($annees)): foreach ($annees as $annee): ?>
                                <tr>
                                    <td class="ps-3 fw-bold text-secondary"><?= htmlspecialchars($annee['libelle']) ?></td>
                                    <td class="text-center"><?= (int)($annee['est_active'] ?? 0) === 1 ? '<span class="badge bg-success-subtle text-success border">Active</span>' : '<span class="badge bg-light text-muted border">Archivée</span>' ?></td>
                                </tr>
                            <?php endforeach; else: ?>
                                <tr><td colspan="2" class="text-center text-muted py-3">Aucune année trouvée.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Ajout rapide de matière -->
            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="card-title mb-0 fw-bold text-warning"><i class="fa-solid fa-book me-2"></i>Ajouter une matière</h6>
                </div>
                <div class="card-body">
                    <form action="<?= BASE_URL ?>admin/traitement_ajout_branche" method="POST">
                        <div class="mb-2">
                            <input type="text" name="nom_branche" class="form-control form-control-sm" placeholder="Nom de la matière" required>
                        </div>
                        <div class="row g-2 mb-2">
                            <div class="col"><input type="number" name="max_tj_semestre" class="form-control form-control-sm" placeholder="Max TJ" required></div>
                            <div class="col"><input type="number" name="max_ex_semestre" class="form-control form-control-sm" placeholder="Max EX" required></div>
                        </div>
                        <select name="classe_id" class="form-select form-select-sm mb-2" required>
                            <option value="">Sélectionner une classe</option>
                            <?php foreach ($classes as $c): ?>
                                <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nom_classe']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn btn-sm btn-warning w-100"><i class="fa-solid fa-save me-1"></i> Enregistrer la matière</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Colonne de droite : Registre des Classes -->
        <div class="col-12 col-lg-7">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 fw-bold"><i class="fa-solid fa-chalkboard-user text-info me-2"></i>Registre des Classes</h5>
                    <a href="<?= BASE_URL ?>admin/ajouter/classe" class="btn btn-sm btn-info text-white py-0"><i class="fa-solid fa-plus"></i></a>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light"><tr><th class="ps-3">Classe</th><th>Niveau</th><th>Option</th></tr></thead>
                        <tbody>
                            <?php if (!empty($classes)): foreach ($classes as $classe): ?>
                                <tr>
                                    <td class="ps-3 fw-bold text-dark"><i class="fa-solid fa-door-open text-muted me-2"></i><?= htmlspecialchars($classe['nom_classe']) ?></td>
                                    <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($classe['nom_promotion'] ?? 'N/A') ?></span></td>
                                    <td class="text-muted small"><?= htmlspecialchars($classe['nom_option'] ?? 'N/A') ?></td>
                                </tr>
                            <?php endforeach; else: ?>
                                <tr><td colspan="3" class="text-center py-5 text-muted">Aucune classe disponible.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>