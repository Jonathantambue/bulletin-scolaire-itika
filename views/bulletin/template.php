<?php
/**
 * Vue / Template : Le Bulletin Officiel de l'ITIKA
 */
$eleve = $data['eleve'];
$notes = $data['notes'];
$rangs = $data['rangs'];

// 1. INITIALISATION DES VARIABLES DE CALCUL GLOBAL
$total_max_general = 0;
$total_obtenu_s1 = 0;
$total_obtenu_s2 = 0;
$total_general_eleve = 0;

// Recherche du rang de l'élève
$mon_rang = " - ";
$total_eleves_classe = count($rangs);
foreach ($rangs as $index => $r) {
    if ((int)$r['eleve_id'] === (int)$eleve['id']) {
        $mon_rang = $index + 1; // Le rang commence à 1
        break;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Bulletin_<?php echo $eleve['matricule']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print { display: none; }
            body { background-color: #fff; font-size: 11px; }
            .table-bordered td, .table-bordered th { border: 1px solid #000 !important; }
        }
        .bulletin-header { border-bottom: 2px double #000; padding-bottom: 10px; }
        .vertical-text { writing-mode: vertical-lr; transform: rotate(180deg); font-size: 0.8rem; }
    </style>
</head>
<body class="bg-white p-4">

<div class="container text-end mb-4 no-print">
    <button class="btn btn-primary fw-bold" onclick="window.print();">
        <i class="fa-solid fa-print me-2"></i> Imprimer le Bulletin (PDF)
    </button>
</div>

<div class="container border border-dark p-4 rounded bg-white">
    
    <div class="row bulletin-header align-items-center text-center">
        <div class="col-3 text-start small">
            <strong>RÉPUBLIQUE DÉMOCRATIQUE DU CONGO</strong><br>
            MINISTÈRE DE L'ÉDUCATION NATIONALE<br>
            PROVINCE : KASAÏ-CENTRAL<br>
            VILLE : KANANGA
        </div>
        <div class="col-6">
            <h4 class="fw-bold mb-0">BULLETIN D'ÉTUDES</h4>
            <h6 class="text-muted fw-semibold">ANNEE SCOLAIRE : <?php echo $_SESSION['annee_scolaire_active']; ?></h6>
        </div>
        <div class="col-3 text-end small">
            <strong>INSTITUT TECHNIQUE INFORMATIQUE<br>DE KANANGA (ITIKA)</strong><br>
            Code Standardisé : ITK-9923
        </div>
    </div>

    <div class="row my-3 bg-light p-2 border rounded">
        <div class="col-md-6">
            Nom, Postnom & Prénom : <strong><?php echo htmlspecialchars($eleve['nom'].' '.$eleve['postnom'].' '.$eleve['prenom']); ?></strong><br>
            Sexe : <strong><?php echo $eleve['sexe']; ?></strong> | Matricule : <strong><?php echo $eleve['matricule']; ?></strong>
        </div>
        <div class="col-md-6 text-md-end">
            Classe : <strong><?php echo htmlspecialchars($eleve['nom_classe']); ?></strong><br>
            Option : <strong><?php echo htmlspecialchars($eleve['nom_option']); ?></strong>
        </div>
    </div>

    <table class="table table-bordered table-striped align-middle text-center mb-4">
        <thead class="table-dark align-middle">
            <tr>
                <th rowspan="2" class="text-start" style="width: 30%;">BRANCHES / MATIÈRES</th>
                <th colspan="3">PREMIER SEMESTRE</th>
                <th colspan="3">SECOND SEMESTRE</th>
                <th rowspan="2" style="width: 10%;">TOTAL ANNUEL</th>
                <th rowspan="2" style="width: 10%;">REPÊCHAGE</th>
            </tr>
            <tr style="font-size: 0.85rem;">
                <th style="width: 8%;">Max TJ</th>
                <th style="width: 8%;">Max Ex</th>
                <th class="table-primary text-dark" style="width: 10%;">Obtenu</th>
                <th style="width: 8%;">Max TJ</th>
                <th style="width: 8%;">Max Ex</th>
                <th class="table-info text-dark" style="width: 10%;">Obtenu</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($notes as $note): 
                // Variables locales par ligne de matière
                $max_tj = (float)$note['max_tj_semestre'];
                $max_ex = (float)$note['max_ex_semestre'];
                $max_matiere_annuel = ($max_tj * 2) + ($max_ex * 2);
                
                $total_max_general += $max_matiere_annuel;

                $obtenu_s1 = ($note['tj_sem1'] !== null || $note['ex_sem1'] !== null) ? (float)$note['tj_sem1'] + (float)$note['ex_sem1'] : 0;
                $obtenu_s2 = ($note['tj_sem2'] !== null || $note['ex_sem2'] !== null) ? (float)$note['tj_sem2'] + (float)$note['ex_sem2'] : 0;
                
                $total_obtenu_s1 += $obtenu_s1;
                $total_obtenu_s2 += $obtenu_s2;

                // Calcul du total annuel de la ligne (Si repêchage existe, il écrase le calcul)
                if ($note['repechage'] !== null) {
                    $ligne_annuel = (float)$note['repechage'];
                } else {
                    $ligne_annuel = $obtenu_s1 + $obtenu_s2;
                }
                $total_general_eleve += $ligne_annuel;
            ?>
                <tr>
                    <td class="text-start fw-bold text-secondary"><?php echo htmlspecialchars($note['nom_branche']); ?></td>
                    <td><?php echo $max_tj; ?></td>
                    <td><?php echo $max_ex; ?></td>
                    <td class="fw-bold table-primary"><?php echo ($note['tj_sem1'] !== null || $note['ex_sem1'] !== null) ? $obtenu_s1 : '-'; ?></td>
                    <td><?php echo $max_tj; ?></td>
                    <td><?php echo $max_ex; ?></td>
                    <td class="fw-bold table-info"><?php echo ($note['tj_sem2'] !== null || $note['ex_sem2'] !== null) ? $obtenu_s2 : '-'; ?></td>
                    <td class="fw-bold fs-6 <?php echo ($ligne_annuel < ($max_matiere_annuel / 2)) ? 'text-danger' : 'text-success'; ?>">
                        <?php echo $ligne_annuel; ?> / <?php echo $max_matiere_annuel; ?>
                    </td>
                    <td class="font-monospace fw-bold text-warning table-light">
                        <?php echo ($note['repechage'] !== null) ? $note['repechage'] : ''; ?>
                    </td>
                </tr>
            <?php endforeach; ?>

            <tr class="table-dark fw-bold border-top border-dark fs-6">
                <td class="text-start">TOTAUX GÉNÉRAUX</td>
                <td colspan="2">Max Sem: <?php echo $total_max_general / 2; ?></td>
                <td class="table-primary text-dark"><?php echo $total_obtenu_s1; ?></td>
                <td colspan="2">Max Sem: <?php echo $total_max_general / 2; ?></td>
                <td class="table-info text-dark"><?php echo $total_obtenu_s2; ?></td>
                <td class="text-warning"><?php echo $total_general_eleve; ?> / <?php echo $total_max_general; ?></td>
                <td class="table-light"></td>
            </tr>

            <tr class="fw-bold align-middle" style="background-color: #f8f9fa;">
                <td class="text-start text-uppercase small text-muted">Pourcentage & Mentions</td>
                <td colspan="2" class="small">Pourcentage S1</td>
                <td class="text-primary"><?php echo $total_max_general > 0 ? round(($total_obtenu_s1 / ($total_max_general / 2)) * 100, 1) : 0; ?>%</td>
                <td colspan="2" class="small">Pourcentage S2</td>
                <td class="text-info"><?php echo $total_max_general > 0 ? round(($total_obtenu_s2 / ($total_max_general / 2)) * 100, 1) : 0; ?>%</td>
                <td class="fs-5 text-success">
                    <?php 
                    $pourcentage_final = $total_max_general > 0 ? round(($total_general_eleve / $total_max_general) * 100, 1) : 0;
                    echo $pourcentage_final; 
                    ?>%
                </td>
                <td></td>
            </tr>
        </tbody>
    </table>

    <div class="row align-items-center mt-4">
        <div class="col-md-4">
            <div class="border border-dark p-3 rounded text-center">
                <span class="small d-block text-uppercase text-muted fw-bold">Rang de l'Élève</span>
                <h3 class="fw-bold my-1 text-primary"><?php echo $mon_rang; ?><sup><?php echo $mon_rang == 1 ? 'er' : 'e'; ?></sup></h3>
                <small class="text-muted">sur <?php echo $total_eleves_classe; ?> élèves classés</small>
            </div>
        </div>
        <div class="col-md-4 text-center">
            <span class="small d-block text-uppercase text-muted fw-bold">Décision du Jury</span>
            <h4 class="fw-bold my-2 <?php echo ($pourcentage_final >= 50) ? 'text-success' : 'text-danger'; ?>">
                <?php echo ($pourcentage_final >= 50) ? 'A PASSÉ AVEC SUCCÈS' : 'A ÉCHOUÉ'; ?>
            </h4>
        </div>
        <div class="col-md-4 text-center small text-muted">
            Fait à Kananga, le <?php echo date('d/m/Y'); ?><br><br>
            <strong>Le Chef d'Établissement (Préfet)</strong><br>
            <span class="d-block mt-4 text-dark font-monospace">[Sceau et Signature]</span>
        </div>
    </div>

</div>

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
</body>
</html>