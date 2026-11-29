<main class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fa-solid fa-user-plus me-2"></i> Inscription d'un nouvel élève</h5>
                    <a href="<?= BASE_URL ?>admin/saisir_notes" class="btn btn-sm btn-light text-primary">
                        <i class="fa-solid fa-list me-1"></i> Voir la liste
                    </a>
                </div>
                <div class="card-body p-4">
                    <form action="<?= BASE_URL ?>admin/traitement_inscription" method="POST">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">Matricule</label>
                                <input type="text" name="matricule" class="form-control" placeholder="Ex: MAT001" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">Nom</label>
                                <input type="text" name="nom" class="form-control" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">Post-nom</label>
                                <input type="text" name="postnom" class="form-control">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">Prénom</label>
                                <input type="text" name="prenom" class="form-control">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">Sexe</label>
                                <select name="sexe" class="form-select" required>
                                    <option value="M">Masculin</option>
                                    <option value="F">Féminin</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">Mot de passe</label>
                                <input type="password" name="password" class="form-control" value="123456" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Classe</label>
                                <select name="classe_id" class="form-select" required>
                                    <?php if (!empty($classes)): ?>
                                        <?php foreach ($classes as $classe): ?>
                                            <option value="<?= $classe['id'] ?>"><?= htmlspecialchars($classe['nom_classe']) ?></option>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <option value="">Aucune classe disponible</option>
                                    <?php endif; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Année Scolaire</label>
                                <select name="annee_id" class="form-select" required>
                                    <?php if (!empty($annees)): ?>
                                        <?php foreach ($annees as $annee): ?>
                                            <option value="<?= $annee['id'] ?>"><?= htmlspecialchars($annee['libelle']) ?></option>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <option value="">Aucune année disponible</option>
                                    <?php endif; ?>
                                </select>
                            </div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-3">
                            <a href="<?= BASE_URL ?>admin/structures" class="btn btn-secondary px-4">Annuler</a>
                            <button type="submit" class="btn btn-primary px-4"><i class="fa-solid fa-check me-2"></i> Inscrire l'élève</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>