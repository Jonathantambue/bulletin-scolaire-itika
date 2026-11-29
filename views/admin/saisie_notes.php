<div class="container-fluid py-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fa-solid fa-pen-to-square me-2"></i>
                Saisie des notes : <?= htmlspecialchars($eleve['nom'] . ' ' . $eleve['prenom']) ?>
            </h5>
            <span class="badge bg-primary">Classe : <?= htmlspecialchars($eleve['nom_classe'] ?? 'Non définie') ?></span>
        </div>
        
        <div class="card-body">
            <?php if (empty($notes)): ?>
                <div class="alert alert-warning">Aucune branche trouvée pour cette classe.</div>
            <?php else: ?>
                <form method="POST" action="<?= BASE_URL ?>admin/enregistrerNotes">
                    <input type="hidden" name="eleve_id" value="<?= $eleve['id'] ?>">
                    <input type="hidden" name="annee_id" value="<?= $eleve['annee_scolaire_id'] ?? '' ?>">
                    
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle" style="font-size: 0.9rem;">
                            <thead class="table-light text-center">
                                <tr>
                                    <th rowspan="2">Branche</th>
                                    <th colspan="3">Premier Semestre</th>
                                    <th colspan="3">Second Semestre</th>
                                    <th colspan="2">Repêchage</th>
                                </tr>
                                <tr>
                                    <th>P1</th><th>P2</th><th>Ex1</th>
                                    <th>P3</th><th>P4</th><th>Ex2</th>
                                    <th>%</th><th>Sign.</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($notes as $note): ?>
                                <tr>
                                    <td class="fw-bold"><?= htmlspecialchars($note['nom_branche'] ?? 'Branche') ?></td>
                                    <!-- Saisie des 6 notes -->
                                    <td><input type="number" step="0.5" name="notes[<?= $note['branche_id'] ?>][p1]" value="<?= $note['p1'] ?? '' ?>" class="form-control form-control-sm"></td>
                                    <td><input type="number" step="0.5" name="notes[<?= $note['branche_id'] ?>][p2]" value="<?= $note['p2'] ?? '' ?>" class="form-control form-control-sm"></td>
                                    <td><input type="number" step="0.5" name="notes[<?= $note['branche_id'] ?>][ex_sem1]" value="<?= $note['ex_sem1'] ?? '' ?>" class="form-control form-control-sm"></td>
                                    <td><input type="number" step="0.5" name="notes[<?= $note['branche_id'] ?>][p3]" value="<?= $note['p3'] ?? '' ?>" class="form-control form-control-sm"></td>
                                    <td><input type="number" step="0.5" name="notes[<?= $note['branche_id'] ?>][p4]" value="<?= $note['p4'] ?? '' ?>" class="form-control form-control-sm"></td>
                                    <td><input type="number" step="0.5" name="notes[<?= $note['branche_id'] ?>][ex_sem2]" value="<?= $note['ex_sem2'] ?? '' ?>" class="form-control form-control-sm"></td>
                                    <!-- Saisie Repêchage -->
                                    <td><input type="text" name="notes[<?= $note['branche_id'] ?>][rep_pourcentage]" value="<?= $note['rep_pourcentage'] ?? '' ?>" class="form-control form-control-sm"></td>
                                    <td><input type="text" name="notes[<?= $note['branche_id'] ?>][rep_signature]" value="<?= $note['rep_signature'] ?? '' ?>" class="form-control form-control-sm"></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-success px-4">
                            <i class="fa-solid fa-save me-2"></i> Enregistrer les notes
                        </button>
                        <a href="<?= BASE_URL ?>admin/liste_eleves/<?= $eleve['classe_id'] ?>" class="btn btn-secondary px-4">Retour</a>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>