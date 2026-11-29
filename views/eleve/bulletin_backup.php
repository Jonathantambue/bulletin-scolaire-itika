<?php
/**
 * BULLETIN OFFICIEL - VERSION FINALE OPTIMISÉE
 */
$root_path = 'http://localhost/bulletin/views/eleve/';

// Sécurité : échappement des textes
if (!function_exists('b_safe')) {
    function b_safe($value, $default = '') {
        return htmlspecialchars((string)($value ?? $default), ENT_QUOTES, 'UTF-8');
    }
}

// FORMATAGE DES NOTES : Affiche un tiret si la note est 0 ou vide
if (!function_exists('b_num')) {
    function b_num($value, $default = '-') {
        // Si vide, null, false ou zéro, on affiche le tiret
        if ($value === null || $value === '' || $value === false || (float)$value == 0) {
            return $default;
        }
        $n = (float)$value;
        return (floor($n) == $n) ? (string)(int)$n : (string)$n;
    }
}

$eleve = $eleve ?? [];
$notes = $notes ?? [];
$rows = [];
$max_general = 0;
$total_general = 0;

if (!empty($notes)) {
    foreach ($notes as $n) {
        // On récupère les valeurs brutes de la base de données
        // On utilise ?? 0 pour éviter les erreurs si la colonne est absente
        $p1  = (float)($n['p1'] ?? 0);
        $p2  = (float)($n['p2'] ?? 0);
        $p3  = (float)($n['p3'] ?? 0);
        $p4  = (float)($n['p4'] ?? 0);
        $ex1 = (float)($n['ex_sem1'] ?? 0);
        $ex2 = (float)($n['ex_sem2'] ?? 0);

        // Calcul des totaux par ligne
        $t1 = $p1 + $p2 + $ex1;
        $t2 = $p3 + $p4 + $ex2;
        $total = $t1 + $t2;

        $maxTJ = (float)($n['max_tj_semestre'] ?? 0);
        $maxEX = (float)($n['max_ex_semestre'] ?? 0);

        // On stocke les données pour le tableau HTML
        $rows[] = [
            'nom_branche'     => $n['nom_branche'] ?? 'Non défini',
            'max_tj_semestre' => $maxTJ,
            'max_ex_semestre' => $maxEX,
            'p1' => $p1, 'p2' => $p2, 'p3' => $p3, 'p4' => $p4,
            'ex_sem1' => $ex1, 'ex_sem2' => $ex2,
            't1' => $t1, 't2' => $t2, 'total' => $total,
            'rep_pourcentage' => $n['rep_pourcentage'] ?? '',
            'rep_signature'   => $n['rep_signature'] ?? ''
        ];

        // Cumul des maxima et des totaux généraux
        // Note : On multiplie par 2 si tes données en BDD sont par semestre (ex: 2 semestres)
        $max_general += ($maxTJ * 4) + ($maxEX * 2);
        $total_general += $total;
    }
}

// Calcul du pourcentage final
$pourcentage = ($max_general > 0) ? round(($total_general / $max_general) * 100, 2) : 0;
?>
<style>
    /* Ton CSS est conservé intégralement pour ne pas briser la mise en page */
    <?php echo file_get_contents(__DIR__ . '/styles_bulletin.css'); // Optionnel si tu veux séparer ?>
    /* (Si tu préfères garder tout dans le fichier, ne touche à rien ici) */
</style>
<style>
/* ---------- Cases de saisie (N° ID, CODE) ---------- */
.id-boxes, .code-boxes {
    display: inline-flex;
    gap: 1px;
    margin-left: 4px;
}
.id-box, .code-box {
    width: 14px;
    height: 16px;
    border: 1px solid #000;
    text-align: center;
    font-size: 8px;
    line-height: 14px;
}

/* ---------- Nouveau header officiel ---------- */
.header-official-new {
    border: 1px solid #000;
    margin-bottom: 0;
    padding: 0;
}

.header-top-new {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 4px 10px;
    gap: 10px;
}

.header-top-new .flag-img {
    width: 50px;
    height: auto;
    object-fit: contain;
}

.header-top-new .emblem-img {
    width: 42px;
    height: auto;
    object-fit: contain;
}

.header-center-new {
    flex: 1;
    text-align: center;
    font-size: 10px;
    line-height: 1.3;
    font-weight: bold;
    text-transform: uppercase;
}

/* N° ID */
.header-id-line {
    border-top: 1px solid #000;
    border-bottom: 1px solid #000;
    padding: 3px 10px;
    font-size: 9px;
    font-weight: bold;
    display: flex;
    align-items: center;
}

/* Province éducationnelle */
.header-province {
    border-bottom: 1px solid #000;
    padding: 3px 10px;
    font-size: 9px;
    font-weight: bold;
}

/* Ligne de séparation */
.header-separator {
    border-bottom: 1px solid #000;
    height: 2px;
}

/* Grille d'infos gauche/droite */
.header-info-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 0;
    font-size: 9px;
    line-height: 1.4;
    border-bottom: 1px solid #000;
}

.header-info-left, .header-info-right {
    padding: 4px 10px;
}

.header-info-left {
    border-right: 1px solid #000;
}

.header-info-grid div {
    margin-bottom: 2px;
}

.header-info-grid strong {
    display: inline-block;
    min-width: 120px;
    font-weight: bold;
}

/* Dotted lines for inputs */
.dotted-line {
    display: inline-block;
    border-bottom: 1px dotted #000;
    min-width: 180px;
    text-align: left;
    padding-left: 4px;
}

/* Titre du bulletin */
.bulletin-title {
    border: 1px solid #000;
    border-top: none;
    text-align: center;
    padding: 4px 6px;
    font-size: 9px;
    font-weight: bold;
    text-transform: uppercase;
    margin-bottom: 0;
    background: #fff;
    letter-spacing: 0.5px;
}

/* Header legacy (gardé pour compatibilité) */
.header-official { display: none; }

/* ---------- Base ---------- */

.bulletin-wrapper * { box-sizing: border-box; }

.bulletin-wrapper {
    position: relative;
    width: 100%;
    max-width: 820px;
    overflow-x: auto;
    margin: 0 auto;
    background: #fff;
    padding: 8px 10px;
    border: 2px solid #000;
    font-family: Arial, Helvetica, sans-serif;
    color: #000;
}

.watermark {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -45%);
    width: 42%;
    opacity: 0.10;
    pointer-events: none;
    z-index: 0;
}

.content-box { position: relative; z-index: 1; }

/* ---------- En-tete ---------- */
.header-official {
    border: 1px solid #000;
    margin-bottom: 8px;
    padding: 6px 10px;
}

.header-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 10px;
}

.header-top img {
    width: 32px;
    height: auto;
    object-fit: contain;
}

.header-center {
    flex: 1;
    text-align: center;
    font-size: 9px;
    line-height: 1.25;
    font-weight: bold;
    text-transform: uppercase;
}

.info-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 6px;
    margin-top: 4px;
    font-size: 9px;
    line-height: 1.3;
}

.info-grid strong {
    display: inline-block;
    min-width: 92px;
}

/* ---------- Tableau unique ---------- */
.bulletin-table {
    width: 100%;
    border-collapse: collapse;
    table-layout: fixed;
    font-size: 9px;
    border: 1px solid #000;
}

.bulletin-table th,
.bulletin-table td {
    border: 1px solid #000;
    padding: 2px 3px;
    text-align: center;
    vertical-align: middle;
    word-break: break-word;
}

.bulletin-table thead th {
    font-weight: bold;
    background: #fff;
}

/* Zone repechage fusionnee : sans bordure interne pour apparence continue */
.cell-rep-fusion {
    border-left: 1px solid #000 !important;
    border-right: 1px solid #000 !important;
    border-top: none !important;
    border-bottom: none !important;
    background: #fff;
}
.row-recap .cell-rep-fusion,
.row-place .cell-rep-fusion,
.row-signature .cell-rep-fusion {
    border-top: 1px solid #000 !important;
    border-bottom: 1px solid #000 !important;
}

/* Grille fixe : 16 colonnes — largeurs conformes au modele officiel */
.c-branch    { width: 16%; }   /* BRANCHES */
.c-max       { width: 7%; }    /* MAX S1, MAX S2 */
.c-tj        { width: 3.5%; }  /* 1P, 2P, 3P, 4P */
.c-max-ex    { width: 5.5%; }  /* MAX exam S1, S2 */
.c-exam      { width: 4.5%; }  /* EXAM S1, S2 */
.c-total     { width: 7%; }    /* TOTAL S1, S2 */
.c-total-gen { width: 9%; }    /* TOTAL GENERAL */
.c-rep       { width: 6.5%; }  /* % et SIGN. */

.text-left { text-align: left !important; padding-left: 5px !important; }
.fw-bold { font-weight: bold; }

/* Zone repechage (fond noir) */
.header-repechage {
    background: #000 !important;
    color: #fff !important;
    font-weight: bold;
}

.cell-data { background: #fff !important; }

/* Ligne de separation epaisse entre notes et recap */
.recap-sep td {
    height: 2px;
    padding: 0 !important;
    border-top: 2px solid #000 !important;
}

/* Styles generaux */

/* Hauteurs des lignes de recap conformes au modele officiel */
.row-recap td {
    height: 22px;
    padding: 1px 3px !important;
    line-height: 1.1;
}
.row-place td {
    height: 22px;
    padding: 2px 3px !important;
    line-height: 1.1;
}
.row-app td {
    height: 22px;
    padding: 2px 3px !important;
    line-height: 1.15;
}
.row-signature td {
    height: 22px;
    padding: 2px 3px !important;
}

/* Zone vide signature */
.signature-empty {
    height: 50px;
    background: #fff;
}

/* ---------- Zone decision (colonne 15-16) ---------- */
.decision-block {
    font-size: 10px;
    line-height: 1.45;
    text-align: left;
    vertical-align: top;
    padding: 6px !important;
    background: #fff;
}

/* ---------- Section decisions en bas ---------- */
.decision-section {
    border: 1px solid #000;
    border-top: none;
    padding: 5px 8px;
    font-size: 9px;
    line-height: 1.4;
    background: #fff;
}

.decision-row {
    margin-bottom: 2px;
}

.decision-options {
    margin-bottom: 6px;
}

.signature-row {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    text-align: center;
    margin-top: 6px;
}

.sig-box {
    width: 30%;
}

.sig-line {
    border-top: 1px solid #000;
    padding-top: 3px;
    margin-top: 20px;
    font-weight: bold;
}

.sig-center {
    width: 25%;
    padding-top: 30px;
    font-weight: bold;
}

.sig-right {
    width: 35%;
    text-align: right;
}

.sig-right div { margin-bottom: 4px; }

/* ---------- Note legale ---------- */
.legal-note {
    font-size: 9px;
    text-align: center;
    line-height: 1.5;
    margin-top: 6px;
}

/* ---------- Bouton ---------- */
.print-btn-wrap {
    margin-top: 12px;
    text-align: right;
}

.print-btn {
    background: #111;
    color: #fff;
    border: none;
    padding: 8px 14px;
    cursor: pointer;
    font-size: 13px;
}

.print-btn:hover { background: #000; }

/* ---------- Print ---------- */
@media print {
    .d-print-none { display: none !important; }
    .bulletin-wrapper {
        box-shadow: none !important;
        border: 2px solid #000 !important;
        padding: 10px !important;
    }
    /* =========================
   RECAPITULATIF
=========================*/

tbody .row-recap td,
tbody .row-place td,
tbody .row-app td,
tbody .row-signature td{
    height:24px;
    vertical-align:middle;
}

tbody .row-recap td:first-child,
tbody .row-place td:first-child,
tbody .row-app td:first-child,
tbody .row-signature td:first-child{
    text-align:left;
    font-weight:bold;
    padding-left:6px;
}

.recap-sep td{
    border-top:2px solid #000 !important;
    padding:0 !important;
    height:2px;
}
}
</style>

<div class="card border-0 shadow-sm p-4 bulletin-wrapper">
    <img src="<?= $root_path ?>logo1.png" class="watermark" alt="Filigrane">

    <div class="content-box">
        <!-- ====== EN-TETE OFFICIEL RDC ====== -->
        <div class="header-official-new">
            <!-- Drapeau + Titre + Embleme -->
            <div class="header-top-new">
                <img src="<?= $root_path ?>logo1.png" class="flag-img" alt="Drapeau RDC">
                <div class="header-center-new">
                    REPUBLIQUE DEMOCRATIQUE DU CONGO<br>
                    MINISTERE DE L'EDUCATION NATIONALE<br>
                    ET NOUVELLE CITOYENNETE
                </div>
                <img src="<?= $root_path ?>logo.png" class="emblem-img" alt="Embleme du Ministere">
            </div>

            <!-- N° ID -->
            <div class="header-id-line">
                <span>N° ID.</span>
                <span class="id-boxes">
                    <?php for($i=0; $i<16; $i++): ?><span class="id-box"></span><?php endfor; ?>
                </span>
            </div>

            <!-- Province educationnelle -->
            <div class="header-province">
                PROVINCE EDUCATIONNELLE : <?= b_safe($eleve['province_educationnelle'] ?? '.................................................................................................') ?>
            </div>

            <!-- Ligne de separation -->
            <div class="header-separator"></div>

            <!-- Grille d'infos -->
            <div class="header-info-grid">
                <div class="header-info-left">
                    <div><strong>VILLE</strong> : <?= b_safe($eleve['ville'] ?? '') ?>................................................................................................</div>
                    <div><strong>COMMUNE / TERRITOIRE</strong><sup>(1)</sup> : <?= b_safe($eleve['commune'] ?? '') ?>................................................................</div>
                    <div><strong>ECOLE</strong> : <?= b_safe($eleve['nom_ecole'] ?? '') ?>..............................................................................................</div>
                    <div><strong>CODE</strong> :
                        <span class="code-boxes">
                            <?php for($i=0; $i<12; $i++): ?><span class="code-box"></span><?php endfor; ?>
                        </span>
                    </div>
                </div>
                <div class="header-info-right">
                    <div><strong>ELEVE</strong> : <?= b_safe(trim(($eleve['nom'] ?? '') . ' ' . ($eleve['postnom'] ?? '')), '') ?>............... <strong>SEXE</strong> : <?= b_safe($eleve['sexe'] ?? '') ?>..........</div>
                    <div><strong>NE (E) A</strong> : <?= b_safe($eleve['lieu_naissance'] ?? '') ?>.................................................................................. <strong>LE</strong> : <?= b_safe($eleve['date_naissance'] ?? '') ?>....../....../..........</div>
                    <div><strong>CLASSE</strong> : <?= b_safe(trim(($eleve['nom_promotion'] ?? '') . ' ' . ($eleve['nom_classe'] ?? '')), '') ?>....................................................................</div>
                    <div><strong>N° PERM.</strong> :
                        <span class="code-boxes">
                            <?php for($i=0; $i<12; $i++): ?><span class="code-box"></span><?php endfor; ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- ====== TITRE DU BULLETIN ====== -->
        <div class="bulletin-title">
            BULLETIN DE LA <?= b_safe($eleve['annee_scolaire_titre'] ?? '7<sup>eme</sup>') ?> ANNEE CYCLE TERMINAL DE L'EDUCATION DE BASE (CTEB) ANNEE SCOLAIRE <?= b_safe($eleve['annee_scolaire'] ?? '2024 - 2025') ?>
        </div>

        <!-- ====== TABLEAU UNIQUE : NOTES + RECAP ====== -->
         
        <table class="bulletin-table">
    <!-- 16 colonnes -->
    <colgroup>
        <col class="c-branch">

        <col class="c-max">
        <col class="c-tj">
        <col class="c-tj">
        <col class="c-max-ex">
        <col class="c-exam">
        <col class="c-total">

        <col class="c-max">
        <col class="c-tj">
        <col class="c-tj">
        <col class="c-max-ex">
        <col class="c-exam">
        <col class="c-total">

        <col class="c-total-gen">

        <col class="c-rep">
        <col class="c-rep">
    </colgroup>

    <thead>

        <tr>
            <th rowspan="3">BRANCHES</th>

            <th colspan="6">PREMIER SEMESTRE</th>

            <th colspan="6">SECOND SEMESTRE</th>

            <th rowspan="3">TOTAL</th>

            <th colspan="2" class="header-repechage">
                EXAMEN DE REPECHAGE
            </th>
        </tr>

        <tr>

            <th rowspan="2">MAX</th>
            <th colspan="2">TRAVAUX JOURNALIERS</th>
            <th rowspan="2">MAX</th>
            <th rowspan="2">EXAM.</th>
            <th rowspan="2">TOTAL</th>

            <th rowspan="2">MAX</th>
            <th colspan="2">TRAVAUX JOURNALIERS</th>
            <th rowspan="2">MAX</th>
            <th rowspan="2">EXAM.</th>
            <th rowspan="2">TOTAL</th>

            <th rowspan="2" class="header-repechage">%</th>
            <th rowspan="2" class="header-repechage">SIGN.</th>

        </tr>

        <tr>

            <th>1P</th>
            <th>2P</th>

            <th>3P</th>
            <th>4P</th>

        </tr>

    </thead>

            <!-- :::::::::::: CORPS - NOTES :::::::::::: -->
        <tbody>
    <?php if (!empty($rows)): ?>
        <?php foreach ($rows as $r): ?>
            <tr class="text-center">
                <td class="text-start"><?= b_safe($r['nom_branche']) ?></td>

                <td><?= b_num($r['max_tj_semestre']) ?></td>
                <td><?= b_num($r['p1']) ?></td>
                <td><?= b_num($r['p2']) ?></td>
                <td><?= b_num($r['max_ex_semestre']) ?></td>
                <td><?= b_num($r['ex_sem1']) ?></td>
                <td class="fw-bold bg-light"><?= b_num($r['t1']) ?></td>

                <td><?= b_num($r['max_tj_semestre']) ?></td>
                <td><?= b_num($r['p3']) ?></td>
                <td><?= b_num($r['p4']) ?></td>
                <td><?= b_num($r['max_ex_semestre']) ?></td>
                <td><?= b_num($r['ex_sem2']) ?></td>
                <td class="fw-bold bg-light"><?= b_num($r['t2']) ?></td>

                <td class="fw-bold"><?= b_num($r['total']) ?></td>
                <td><?= b_num($r['rep_pourcentage']) ?></td>
                <td><?= b_safe($r['rep_signature'], '-') ?></td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="16" class="text-center py-3 fw-bold text-muted">
                Aucune note enregistrée pour cet élève.
            </td>
        </tr>
    <?php endif; ?>
</tbody>


            <!-- :::::::::::: RECAPITULATIF :::::::::::: -->
            <tbody>
                <!-- Separation epaisse -->
                <tr class="recap-sep">
                    <td colspan="16"></td>
                </tr>

                <!-- MAXIMA GENERAUX : barres ||||| dans MAX S1 et MAX S2 seulement, repechage VIDE -->
                <tr class="row-recap">
                    <td class="text-left fw-bold">MAXIMA GENERAUX</td>
                    <td class="text-center">|||||</td>
                    <td class="text-center">/</td>
                    <td class="text-center">/</td>
                    <td class="text-center">/</td>
                    <td class="text-center">/</td>
                    <td class="text-center">/</td>
                    <td class="text-center">| | | | |</td>
                    <td class="text-center">/</td>
                    <td class="text-center">/</td>
                    <td class="text-center">/</td>
                    <td class="text-center">/</td>
                    <td class="text-center">/</td>
                    <td class="fw-bold"><?= b_num($max_general) ?></td>
                    <td rowspan="7" colspan="2" style="font-size:8px; text-align:center; vertical-align:top; padding:4px; line-height:1.4;">
                        <div>Le ....../....../20....</div>
                        <div style="font-weight:bold;">PASSE (1)</div>
                        <div style="font-weight:bold;">DOUBLE (1)</div>
                        <div style="font-weight:bold;">Chef d'Etablissement</div>
                        <div>Sceau de l'Ecole</div>
                    </td>
                </tr>

                <!-- TOTAUX : barres ||||| dans MAX S1 et MAX S2 seulement, repechage VIDE -->
                <tr class="row-recap">
                    <td class="text-left fw-bold">TOTAUX</td>
                    <td class="text-center">| | | | |</td>
                    <td class="text-center">/</td>
                    <td class="text-center">/</td>
                    <td class="text-center">/</td>
                    <td class="text-center">/</td>
                    <td class="text-center">/</td>
                    <td class="text-center">| | | | |</td>
                    <td class="text-center">/</td>
                    <td class="text-center">/</td>
                    <td class="text-center">/</td>
                    <td class="text-center">/</td>
                    <td class="text-center">/</td>
                    <td class="fw-bold"><?= b_num($total_general) ?></td>
                </tr>

                <!-- POURCENTAGE : barres ||||| dans MAX S1 et MAX S2 seulement, repechage VIDE -->
                <tr class="row-recap">
                    <td class="text-left fw-bold">POURCENTAGE</td>
                    <td class="text-center">| | | | |</td>
                    <td class="text-center">/</td>
                    <td class="text-center">/</td>
                    <td class="text-center">/</td>
                    <td class="text-center">/</td>
                    <td class="text-center">/</td>
                    <td class="text-center">| | | | |</td>
                    <td class="text-center">/</td>
                    <td class="text-center">/</td>
                    <td class="text-center">/</td>
                    <td class="text-center">/</td>
                    <td class="text-center">/</td>
                    <td class="fw-bold"><?= b_num($pourcentage) ?> %</td>
                </tr>

                <!-- PLACE / NBRE D'ELEVES : pas de colonnes repechage -->
                <tr class="row-place">
                    <td class="text-left fw-bold">PLACE / NBRE D'ELEVES</td>
                    <td class="text-center">/</td>
                    <td class="text-center">/</td>
                    <td class="text-center">/</td>
                    <td class="text-center">/</td>
                    <td class="text-center">/</td>
                    <td class="text-center fw-bold"><?= b_safe($eleve['rang'] ?? '') ?></td>
                    <td class="text-center">/</td>
                    <td class="text-center">/</td>
                    <td class="text-center">/</td>
                    <td class="text-center">/</td>
                    <td class="text-center">/</td>
                    <td class="text-center fw-bold"><?= b_safe($eleve['effectif'] ?? '') ?></td>
                    <td></td>
                </tr>

                <!-- APPLICATION : repechage contient les mentions -->
                <tr class="row-app">
                    <td class="text-left fw-bold">APPLICATION</td>
                    <td class="text-center">/</td>
                    <td class="text-center">/</td>
                    <td class="text-center">/</td>
                    <td class="text-center">/</td>
                    <td class="text-center">/</td>
                    <td class="text-center">/</td>
                    <td class="text-center">/</td>
                    <td class="text-center">/</td>
                    <td class="text-center">/</td>
                    <td class="text-center">/</td>
                    <td class="text-center">/</td>
                    <td class="text-center">/</td>
                    <td></td>
                </tr>

                <!-- CONDUITE : repechage contient le sceau -->
                <tr class="row-recap">
                    <td class="text-left fw-bold">CONDUITE</td>
                    <td class="text-center">/</td>
                    <td class="text-center">/</td>
                    <td class="text-center">/</td>
                    <td class="text-center">/</td>
                    <td class="text-center">/</td>
                    <td class="text-center">/</td>
                    <td class="text-center">/</td>
                    <td class="text-center">/</td>
                    <td class="text-center">/</td>
                    <td class="text-center">/</td>
                    <td class="text-center">/</td>
                    <td class="text-center">/</td>
                    <td></td>
                </tr>

                <!-- SIGNATURE : vide -->
                <tr class="row-signature">
                    <td class="text-left fw-bold">SIGNATURE</td>
                    <td></td><td></td><td></td><td></td><td></td><td></td>
                    <td></td><td></td><td></td><td></td><td></td><td></td>
                    <td></td>
                </tr>
            </tbody>
        </table>

        <!-- ====== SECTION DECISIONS EN BAS ====== -->
        <div class="decision-section">
            <div class="decision-row">
                - L'eleve ne pourra passer dans la classe superieure s'il n'a subi avec succes un examen de repechage en ........................................................
            </div>
            <div class="decision-options">
                <div>L'eleve passe dans la classe superieure (1) _______________________________________________________</div>
                <div>L'eleve double la classe (1) _______________________________________________________</div>
            </div>

            <div class="signature-row">
                <div class="sig-box">
                    <div class="sig-line">Signature de l'eleve</div>
                </div>
                <div class="sig-center">
                    Sceau de l'Ecole
                </div>
                <div class="sig-right">
                    <div>Fait a ____________________, le ___/___/20___</div>
                    <div style="font-weight:bold; margin-top:20px;">Chef d'Etablissement</div>
                    <div style="margin-top:4px;">Noms et Signature</div>
                </div>
            </div>
        </div>

        <!-- Note legale -->
        <div class="legal-note">
            (1) Biffer la mention inutile.<br>
            <strong>Note importante :</strong> Le bulletin est sans valeur s'il est rature ou surcharge.<br>
            <em>Interdiction formelle de reproduire ce bulletin sous peine des sanctions prevues par la loi.</em><br>
            <strong>IGE/P/S/007</strong>
        </div>

        <!-- Bouton impression -->
        <div class="print-btn-wrap d-print-none">
            <button class="print-btn" onclick="window.print()">Imprimer le bulletin</button>
        </div>
    </div>
</div>