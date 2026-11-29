<div class="container-fluid py-4">
    <div class="d-print-none mb-4">
        <button onclick="window.print()" class="btn btn-primary px-4 shadow-sm">
            <i class="fa-solid fa-print me-2"></i> Imprimer le bulletin
        </button>
        <a href="<?= BASE_URL ?>admin/saisir_notes" class="btn btn-secondary px-4 shadow-sm">
            <i class="fa-solid fa-arrow-left me-2"></i> Retour
        </a>
    </div>

    <div id="bulletin-content" class="bg-white p-4 mx-auto" style="max-width: 800px; border: 2px solid #333;">
        
        <header class="text-center mb-5">
            <h1 class="h3 text-uppercase fw-bold text-decoration-underline">Bulletin Scolaire</h1>
            <p class="text-muted">Année Scolaire : <?= htmlspecialchars($eleve['annee_nom'] ?? '2025-2026') ?></p>
        </header>

        <div class="row mb-4">
            <div class="col-6">
                <p><strong>Nom :</strong> <?= htmlspecialchars(($eleve['nom'] ?? '') . ' ' . ($eleve['postnom'] ?? '') . ' ' . ($eleve['prenom'] ?? '')) ?></p>
                <p><strong>Classe :</strong> <?= htmlspecialchars($eleve['nom_classe'] ?? 'N/A') ?></p>
            </div>
            <div class="col-6 text-end">
                <p><strong>Matricule :</strong> <?= htmlspecialchars($eleve['matricule'] ?? 'N/A') ?></p>
                <p><strong>Date :</strong> <?= date('d/m/Y') ?></p>
            </div>
        </div>

        <table class="table table-bordered border-dark table-sm">
            <thead class="table-light">
                <tr class="text-center">
                    <th class="text-start">Branches</th>
                    <th>Max</th>
                    <th>Total Obtenu</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($bulletin_data['details'])): ?>
                    <?php foreach ($bulletin_data['details'] as $b): ?>
                    <tr>
                        <td><?= htmlspecialchars($b['nom_branche'] ?? 'Inconnu') ?></td>
                        <td class="text-center"><?= (float)($b['max'] ?? 0) ?></td>
                        <td class="text-center fw-bold"><?= (float)($b['total_obtenu'] ?? 0) ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="3" class="text-center">Aucune note enregistrée</td></tr>
                <?php endif; ?>
            </tbody>
            <tfoot class="table-dark">
                <tr>
                    <th class="text-end">TOTAL GÉNÉRAL</th>
                    <th class="text-center"><?= (float)($bulletin_data['max_general'] ?? 0) ?></th>
                    <th class="text-center"><?= (float)($bulletin_data['total_general'] ?? 0) ?></th>
                </tr>
            </tfoot>
        </table>

        <div class="mt-4 p-3 border border-secondary rounded">
            <div class="row">
                <div class="col-6">
                    <p><strong>Pourcentage final :</strong> <?= number_format($bulletin_data['pourcentage_final'] ?? 0, 2) ?>%</p>
                </div>
                <div class="col-6 text-end">
                    <p><strong>Signature :</strong> ..........................</p>
                </div>
            </div>
        </div>
    </div>
</div>