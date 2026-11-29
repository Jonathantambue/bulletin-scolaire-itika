<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h4 text-uppercase fw-bold text-secondary">
            <i class="fa-solid fa-users me-2"></i> Saisie des Notes
        </h2>
        <a href="<?= BASE_URL ?>admin/saisir_notes" class="btn btn-outline-secondary">
            <i class="fa-solid fa-arrow-left me-2"></i> Retour aux classes
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Liste des élèves de la classe</h5>
            <span class="badge bg-primary">Total : <?= count($eleves ?? []) ?></span>
        </div>
        <div class="card-body p-0">
            <?php if (!empty($eleves)): ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Matricule</th>
                                <th>Nom complet</th>
                                <th>Sexe</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($eleves as $eleve): ?>
                            <tr>
                                <td><?= htmlspecialchars($eleve['matricule']) ?></td>
                                <td class="fw-bold"><?= htmlspecialchars($eleve['nom'] . ' ' . $eleve['postnom'] . ' ' . $eleve['prenom']) ?></td>
                                <td><?= htmlspecialchars($eleve['sexe']) ?></td>
                                <td class="text-center">
                                    <a href="<?= BASE_URL ?>admin/saisir_notes/<?= $classe_id ?>/<?= $eleve['id'] ?>" class="btn btn-sm btn-success me-1">
                                        <i class="fa-solid fa-pen-to-square"></i> Notes
                                    </a>
                                    
                                    <a href="<?= BASE_URL ?>admin/bulletin/<?= $eleve['id'] ?>" class="btn btn-sm btn-info text-white" target="_blank">
                                        <i class="fa-solid fa-file-lines"></i> Bulletin
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="p-4 text-center">
                    <div class="alert alert-info mb-0">
                        <i class="fa-solid fa-circle-info me-2"></i> Aucun élève n'est encore inscrit dans cette classe.
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>