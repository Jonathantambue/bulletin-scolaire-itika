<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2"><i class="fa-solid fa-filter text-warning me-2"></i>Saisie des Notes</h1>
    </div>

    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">
            
            <div class="card border-0 bg-white shadow-sm rounded-3 mt-4">
                <div class="card-header bg-dark text-white py-3 text-center rounded-top-3">
                    <h5 class="mb-0 fw-bold"><i class="fa-solid fa-layer-group me-2 text-warning"></i>Sélection de la Classe</h5>
                    <small class="text-white-50">Filtre dynamique de saisie des points</small>
                </div>
                <div class="card-body p-4">
                    
                    <form action="<?= BASE_URL ?>prefet/encodage" method="GET">
                        
                        <div class="mb-3">
                            <label for="annee" class="form-label fw-bold text-secondary">1. Année Scolaire</label>
                            <select name="annee" id="annee" class="form-select form-select-lg" required>
                                <?php foreach ($data['annees'] as $annee): ?>
                                    <option value="<?php echo $annee['id']; ?>" <?php echo ($annee['annee'] === $data['annee_active']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($annee['annee']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="promotion" class="form-label fw-bold text-secondary">2. Niveau (Promotion)</label>
                            <select name="promotion" id="promotion" class="form-select form-select-lg" required>
                                <option value="" selected disabled>-- Choisir un niveau --</option>
                                <?php foreach ($data['promotions'] as $promo): ?>
                                    <option value="<?php echo $promo['id']; ?>">
                                        <?php echo htmlspecialchars($promo['nom_promotion']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="option" class="form-label fw-bold text-secondary">3. Option d'Études</label>
                            <select name="option" id="option" class="form-select form-select-lg" disabled required>
                                <option value="" selected disabled>-- En attente du niveau --</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="classe" class="form-label fw-bold text-secondary">4. Local / Classe</label>
                            <select name="classe" id="classe" class="form-select form-select-lg" disabled required>
                                <option value="" selected disabled>-- En attente de l'option --</option>
                            </select>
                        </div>

                        <div class="d-grid">
                            <button type="submit" id="btnValiderSelection" class="btn btn-lg btn-warning fw-bold text-dark shadow-sm" disabled>
                                <i class="fa-solid fa-table-list me-2"></i>Ouvrir la grille d'encodage
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</main>