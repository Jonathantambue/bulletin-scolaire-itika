<?php
/**
 * Vue : Grille d'encodage matricielle des notes (Saisie asynchrone)
 */
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fa-solid fa-table text-warning me-2"></i>Grille d'encodage des points</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="/itika-bulletin/prefet/selection" class="btn btn-sm btn-secondary me-2">
            <i class="fa-solid fa-arrow-left me-1"></i> Changer de classe
        </a>
        <button class="btn btn-sm btn-success" onclick="window.location.reload();">
            <i class="fa-solid fa-rotate me-1"></i> Actualiser les totaux
        </button>
    </div>
</div>

<div class="card border-0 bg-white shadow-sm rounded-3 mb-4">
    <div class="card-header bg-light py-3">
        <div class="row align-items-center">
            <div class="col-md-6">
                <span class="text-muted small text-uppercase d-block fw-bold">Session d'encodage</span>
                <h5 class="mb-0 fw-bold text-dark">
                    Classe : <span class="text-primary"><?php echo count($data['eleves']) > 0 ? htmlspecialchars($data['eleves'][0]['nom_classe'] ?? 'Sélectionnée') : 'Sélectionnée'; ?></span>
                </h5>
            </div>
            <div class="col-md-6 text-md-end mt-2 mt-md-0">
                <span class="badge bg-dark px-3 py-2">
                    <i class="fa-solid fa-users me-1 text-warning"></i> Total élèves : <strong><?php echo count($data['eleves']); ?></strong>
                </span>
            </div>
        </div>
    </div>
    
    <div class="card-body p-0">
        <div class="table-responsive" style="max-height: 650px; overflow-y: auto;">
            <table class="table table-bordered table-hover align-middle mb-0 text-center" style="min-width: 1200px;">
                <thead class="table-dark align-middle sticky-top">
                    <tr>
                        <th rowspan="2" class="ps-3 text-start" style="width: 250px; left: 0; z-index: 3;">Nom complet de l'Élève</th>
                        <?php foreach ($data['branches'] as $branche): ?>
                            <th colspan="5" class="border-bottom border-secondary small py-1 font-monospace">
                                <?php echo htmlspecialchars($branche['nom_branche']); ?>
                                <span class="d-block text-warning small" style="font-size: 0.75rem;">
                                    Max TJ : <?php echo $branche['max_tj_semestre']; ?> | Max Ex : <?php echo $branche['max_ex_semestre']; ?>
                                </span>
                            </th>
                        <?php endforeach; ?>
                        <th rowspan="2" style="width: 100px;">Actions</th>
                    </tr>
                    <tr style="font-size: 0.8rem;">
                        <?php foreach ($data['branches'] as $branche): ?>
                            <th class="table-primary text-primary" style="width: 55px;">TJ1</th>
                            <th class="table-primary text-primary" style="width: 55px;">EX1</th>
                            <th class="table-info text-info" style="width: 55px;">TJ2</th>
                            <th class="table-info text-info" style="width: 55px;">EX2</th>
                            <th class="table-warning text-warning" style="width: 55px;">REP</th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($data['eleves'])): ?>
                        <tr>
                            <td colspan="<?php echo (count($data['branches']) * 5) + 2; ?>" class="py-5 text-muted">
                                <i class="fa-solid fa-folder-open fa-2x d-block mb-2"></i>
                                Aucun élève inscrit dans cette classe pour cette année.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($data['eleves'] as $eleve): ?>
                            <tr>
                                <td class="text-start ps-3 fw-bold bg-light" style="position: sticky; left: 0; z-index: 2; box-shadow: 2px 0 5px rgba(0,0,0,0.05);">
                                    <span class="text-dark"><?php echo htmlspecialchars($eleve['nom'] . ' ' . $eleve['postnom'] . ' ' . $eleve['prenom']); ?></span>
                                    <small class="d-block text-muted font-monospace" style="font-size: 0.7rem;"><?php echo $eleve['matricule']; ?></small>
                                </td>

                                <?php foreach ($data['branches'] as $branche): 
                                    // Extraction ou initialisation des notes de la cellule actuelle
                                    $db = Database::getInstance();
                                    $stmt = $db->prepare("SELECT * FROM notes WHERE eleve_id = ? AND branche_id = ? AND annee_scolaire_id = ? LIMIT 1");
                                    $stmt->execute([$eleve['id'], $branche['id'], $data['annee_id']]);
                                    $currentNote = $stmt->fetch();

                                    // Si aucune ligne de note n'existe encore pour ce couple, on la génère automatiquement pour éviter les bugs
                                    if (!$currentNote) {
                                        $stmtInsert = $db->prepare("INSERT INTO notes (eleve_id, branche_id, annee_scolaire_id) VALUES (?, ?, ?)");
                                        $stmtInsert->execute([$eleve['id'], $branche['id'], $data['annee_id']]);
                                        $note_id = $db->lastInsertId();
                                        $currentNote = ['id' => $note_id, 'tj_sem1' => null, 'ex_sem1' => null, 'tj_sem2' => null, 'ex_sem2' => null, 'repechage' => null];
                                    } else {
                                        $note_id = $currentNote['id'];
                                    }
                                ?>
                                    <td class="p-1">
                                        <input type="number" step="0.5" min="0" max="<?php echo $branche['max_tj_semestre']; ?>" 
                                               class="form-control form-control-sm text-center ajax-note-input p-1" 
                                               data-note-id="<?php echo $note_id; ?>" data-champ="tj_sem1"
                                               value="<?php echo $currentNote['tj_sem1']; ?>" style="font-size: 0.8rem;">
                                    </td>
                                    <td class="p-1">
                                        <input type="number" step="0.5" min="0" max="<?php echo $branche['max_ex_semestre']; ?>" 
                                               class="form-control form-control-sm text-center ajax-note-input p-1" 
                                               data-note-id="<?php echo $note_id; ?>" data-champ="ex_sem1"
                                               value="<?php echo $currentNote['ex_sem1']; ?>" style="font-size: 0.8rem;">
                                    </td>
                                    <td class="p-1">
                                        <input type="number" step="0.5" min="0" max="<?php echo $branche['max_tj_semestre']; ?>" 
                                               class="form-control form-control-sm text-center ajax-note-input p-1" 
                                               data-note-id="<?php echo $note_id; ?>" data-champ="tj_sem2"
                                               value="<?php echo $currentNote['tj_sem2']; ?>" style="font-size: 0.8rem;">
                                    </td>
                                    <td class="p-1">
                                        <input type="number" step="0.5" min="0" max="<?php echo $branche['max_ex_semestre']; ?>" 
                                               class="form-control form-control-sm text-center ajax-note-input p-1" 
                                               data-note-id="<?php echo $note_id; ?>" data-champ="ex_sem2"
                                               value="<?php echo $currentNote['ex_sem2']; ?>" style="font-size: 0.8rem;">
                                    </td>
                                    <td class="p-1 table-warning">
                                        <input type="number" step="0.5" min="0" max="<?php echo ($branche['max_tj_semestre'] + $branche['max_ex_semestre']) * 2; ?>" 
                                               class="form-control form-control-sm text-center ajax-note-input p-1 border-warning" 
                                               data-note-id="<?php echo $note_id; ?>" data-champ="repechage"
                                               value="<?php echo $currentNote['repechage']; ?>" style="font-size: 0.8rem;">
                                    </td>
                                <?php endforeach; ?>

                                <td class="p-1">
                                    <a href="/itika-bulletin/bulletin/voir/<?php echo $eleve['id']; ?>/<?php echo $data['annee_id']; ?>" 
                                       target="_blank" class="btn btn-sm btn-outline-primary py-1 px-2" title="Prévisualiser le bulletin">
                                        <i class="fa-solid fa-id-card"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="alert alert-info py-2 shadow-sm rounded-3">
    <i class="fa-solid fa-circle-info text-primary me-2"></i>
    <strong>Saisie Automatique :</strong> Toute valeur saisie est enregistrée dès que vous changez de case ou appuyez sur Entrée. Les cellules rouges indiquent un dépassement du maximum autorisé.
</div>