<?php
/**
 * =============================================================================
 * BULLETIN OFFICIEL RDC - MODÈLE CONFORME AVEC CALCULS AUTOMATIQUES
 * =============================================================================
 * Variables attendues : $eleve (array), $notes (array)
 * 
 * Le modèle $notes attend un tableau de branches avec :
 *   nom_branche, max_tj_semestre, max_ex_semestre, 
 *   p1, p2, p3, p4, ex_sem1, ex_sem2,
 *   rep_pourcentage, rep_signature
 * 
 * Si domaine et sous_domaine sont présents, le bulletin les groupe
 * automatiquement avec des bandeaux de section.
 */

// Chemin racine pour les images (logo, drapeau, emblème)
$root_path = 'http://localhost/bulletin/views/eleve/';

// ============================================================================
// FONCTIONS DE FORMATAGE
// ============================================================================

/**
 * Échappement HTML sécurisé
 */
if (!function_exists('b_safe')) {
    function b_safe($value, $default = '') {
        return htmlspecialchars((string)($value ?? $default), ENT_QUOTES, 'UTF-8');
    }
}

/**
 * Formatage d'une note : affiche '-' si null/vide/0
 * Pour l'affichage des notes individuelles
 */
if (!function_exists('b_note')) {
    function b_note($value) {
        if ($value === null || $value === '' || $value === false) {
            return '-';
        }
        $n = (float)$value;
        if (abs($n) < 0.0001) {
            return '-';
        }
        return (floor($n) == $n) ? (string)(int)$n : (string)$n;
    }
}

/**
 * Formatage d'un total : accepte 0 comme valeur valide
 */
if (!function_exists('b_total')) {
    function b_total($value) {
        if ($value === null || $value === '' || $value === false) {
            return '-';
        }
        $n = (float)$value;
        return (floor($n) == $n) ? (string)(int)$n : (string)$n;
    }
}

/**
 * Formatage d'un pourcentage
 */
if (!function_exists('b_pct')) {
    function b_pct($value) {
        if ($value === null || $value === '' || $value === false) {
            return '-';
        }
        $n = (float)$value;
        return number_format($n, 2, '.', '') . ' %';
    }
}

// ============================================================================
// PRÉPARATION DES DONNÉES
// ============================================================================

$eleve = $eleve ?? [];
$notes = $notes ?? [];

// ------------------------------------------------------------------------
// 1. Calculs pour chaque ligne de branche
// ------------------------------------------------------------------------
$rows = [];

// Sommes pour le récapitulatif (MAXIMA GÉNÉRAUX et TOTAUX)
$sum_max_tj = 0;     // Somme des MAX TJ (S1 et S2)
$sum_max_ex = 0;     // Somme des MAX EXAM (S1 et S2)
$sum_p1 = 0; $sum_p2 = 0; $sum_p3 = 0; $sum_p4 = 0;
$sum_ex1 = 0; $sum_ex2 = 0;
$sum_t1 = 0; $sum_t2 = 0; $sum_total = 0;
$max_general = 0;    // Somme des maxima généraux (pour %)
$total_general = 0;  // Somme des points obtenus (pour %)

foreach ($notes as $n) {
    // --- Valeurs brutes ---
    $p1  = (float)($n['p1'] ?? 0);
    $p2  = (float)($n['p2'] ?? 0);
    $p3  = (float)($n['p3'] ?? 0);
    $p4  = (float)($n['p4'] ?? 0);
    $ex1 = (float)($n['ex_sem1'] ?? 0);
    $ex2 = (float)($n['ex_sem2'] ?? 0);

    // --- Calculs automatiques ---
    $t1 = $p1 + $p2 + $ex1;           // Total Semestre 1
    $t2 = $p3 + $p4 + $ex2;           // Total Semestre 2
    $total = $t1 + $t2;               // Total Général

    $maxTJ = (float)($n['max_tj_semestre'] ?? 0);
    $maxEX = (float)($n['max_ex_semestre'] ?? 0);

    // --- Maxima pour cette branche : (MAX TJ × 4 périodes) + (MAX EX × 2 examens) ---
    $max_branche = ($maxTJ * 4) + ($maxEX * 2);

    $rows[] = [
        'nom_branche'     => $n['nom_branche'] ?? 'Non défini',
        'max_tj_semestre' => $maxTJ,
        'max_ex_semestre' => $maxEX,
        'p1' => $p1, 'p2' => $p2, 'p3' => $p3, 'p4' => $p4,
        'ex_sem1' => $ex1, 'ex_sem2' => $ex2,
        't1' => $t1, 't2' => $t2, 'total' => $total,
        'max_branche' => $max_branche,
        'rep_pourcentage' => $n['rep_pourcentage'] ?? '',
        'rep_signature' => $n['rep_signature'] ?? '',
        'domaine' => $n['domaine'] ?? null,
        'sous_domaine' => $n['sous_domaine'] ?? null,
    ];

    // --- Accumulation des sommes par colonne pour le récapitulatif ---
    $sum_max_tj += $maxTJ;
    $sum_max_ex += $maxEX;
    $sum_p1 += $p1; $sum_p2 += $p2; $sum_p3 += $p3; $sum_p4 += $p4;
    $sum_ex1 += $ex1; $sum_ex2 += $ex2;
    $sum_t1 += $t1; $sum_t2 += $t2; $sum_total += $total;
    $max_general += $max_branche;
    $total_general += $total;
}

// --- Pourcentages par période et semestre ---
$pct_1p = ($sum_max_tj > 0) ? round(($sum_p1 / $sum_max_tj) * 100, 2) : 0;
$pct_2p = ($sum_max_tj > 0) ? round(($sum_p2 / $sum_max_tj) * 100, 2) : 0;
$pct_ex1 = ($sum_max_ex > 0) ? round(($sum_ex1 / $sum_max_ex) * 100, 2) : 0;

$pct_3p = ($sum_max_tj > 0) ? round(($sum_p3 / $sum_max_tj) * 100, 2) : 0;
$pct_4p = ($sum_max_tj > 0) ? round(($sum_p4 / $sum_max_tj) * 100, 2) : 0;
$pct_ex2 = ($sum_max_ex > 0) ? round(($sum_ex2 / $sum_max_ex) * 100, 2) : 0;

// --- Pourcentage général ---
$pourcentage = ($max_general > 0) 
    ? round(($total_general / $max_general) * 100, 2) 
    : 0;

// ------------------------------------------------------------------------
// 2. Groupement par Domaine / Sous-domaine (si les données l'ont)
// ------------------------------------------------------------------------
$grouped = false;
$domaines = [];

foreach ($rows as $r) {
    if (!empty($r['domaine'])) {
        $grouped = true;
        $dom = $r['domaine'];
        $sd = $r['sous_domaine'] ?? 'Général';
        if (!isset($domaines[$dom])) {
            $domaines[$dom] = [];
        }
        if (!isset($domaines[$dom][$sd])) {
            $domaines[$dom][$sd] = [];
        }
        $domaines[$dom][$sd][] = $r;
    }
}

// ------------------------------------------------------------------------
// 3. Construction du titre avec exposants Unicode
// ------------------------------------------------------------------------
$nom_promotion = $eleve['nom_promotion'] ?? '';
$promotion_aff = $nom_promotion;

if (preg_match('/^(\d+)(?:ere|ère|ERE|ÈRE)$/i', $nom_promotion, $m)) {
    $promotion_aff = $m[1] . 'ᵉʳᵉ';       // 1ère
} elseif (preg_match('/^(\d+)(?:eme|ème|EME)$/i', $nom_promotion, $m)) {
    $promotion_aff = $m[1] . 'ᵉᵐᵉ';       // 7ème, 8ème, etc.
} elseif (is_numeric($nom_promotion)) {
    $promotion_aff = $nom_promotion . 'ᵉᵐᵉ';
}

$annee_scolaire = b_safe($eleve['annee_scolaire'] ?? '2024 - 2025');

$titre_bulletin = 'BULLETIN DE LA ' . b_safe($promotion_aff) 
    . ' ANNÉE CYCLE TERMINAL DE L\'ÉDUCATION DE BASE (CTEB) '
    . 'ANNÉE SCOLAIRE ' . $annee_scolaire;

?>

<!-- ==================================================================== -->
<!-- STYLES CSS COMPLET                                                    -->
<!-- ==================================================================== -->
<style>
/* ============================================================
   BULLETIN OFFICIEL RDC - STYLES CONFORMES AU MODÈLE
   ============================================================ */

/* ---------- Reset de base ---------- */
.bulletin-wrapper * { box-sizing: border-box; margin: 0; padding: 0; }

.bulletin-wrapper {
    position: relative;
    width: 100%;
    max-width: 900px;
    margin: 0 auto;
    background: #fff;
    padding: 10px 12px;
    border: 2px solid #000;
    font-family: "Times New Roman", Times, serif;
    color: #000;
    font-size: 9px;
    line-height: 1.2;
}

/* Filigrane */
.watermark {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -45%);
    width: 40%;
    opacity: 0.08;
    pointer-events: none;
    z-index: 0;
}

.content-box { position: relative; z-index: 1; }

/* ---------- Cases de saisie ---------- */
.id-boxes, .code-boxes {
    display: inline-flex;
    gap: 1px;
    margin-left: 4px;
    vertical-align: middle;
}
.id-box, .code-box {
    width: 14px;
    height: 16px;
    border: 1px solid #000;
    text-align: center;
    font-size: 8px;
    line-height: 14px;
    display: inline-block;
}

/* ============================================================
   EN-TÊTE OFFICIEL
   ============================================================ */
.header-official {
    border: 1px solid #000;
    margin-bottom: 0;
}

.header-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 4px 10px;
    gap: 10px;
}

.header-top .flag-img {
    width: 55px;
    height: auto;
    object-fit: contain;
}

.header-top .emblem-img {
    width: 45px;
    height: auto;
    object-fit: contain;
}

.header-center {
    flex: 1;
    text-align: center;
    font-size: 10px;
    line-height: 1.3;
    font-weight: bold;
    text-transform: uppercase;
}

/* Ligne N° ID */
.header-id-line {
    border-top: 1px solid #000;
    border-bottom: 1px solid #000;
    padding: 3px 10px;
    font-size: 9px;
    font-weight: bold;
    display: flex;
    align-items: center;
}

/* Province */
.header-province {
    border-bottom: 1px solid #000;
    padding: 3px 10px;
    font-size: 9px;
    font-weight: bold;
}

/* Séparateur */
.header-separator {
    border-bottom: 1px solid #000;
    height: 3px;
}

/* Grille infos */
.header-info-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 0;
    font-size: 9px;
    line-height: 1.4;
    border-bottom: 1px solid #000;
}

.header-info-left, .header-info-right {
    padding: 4px 8px;
}

.header-info-left {
    border-right: 1px solid #000;
}

.header-info-grid div {
    margin-bottom: 2px;
}

.header-info-grid strong {
    display: inline-block;
    min-width: 110px;
    font-weight: bold;
}

/* Titre du bulletin */
.bulletin-title {
    border: 1px solid #000;
    border-top: none;
    text-align: center;
    padding: 5px 6px;
    font-size: 9px;
    font-weight: bold;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    background: #fff;
}

/* ============================================================
   TABLEAU DES NOTES
   ============================================================ */
.bulletin-table {
    width: 100%;
    border-collapse: collapse;
    table-layout: fixed;
    font-size: 9px;
    border: 1px solid #000;
    border-top: none;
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

/* Largeurs des colonnes (16 colonnes) */
.c-branch    { width: 15%; }
.c-max       { width: 6.5%; }
.c-tj        { width: 3.5%; }
.c-max-ex    { width: 5.5%; }
.c-exam      { width: 4.5%; }
.c-total     { width: 6.5%; }
.c-total-gen { width: 8%; }
.c-rep       { width: 6.5%; }

/* Alignements */
.text-left { text-align: left !important; padding-left: 4px !important; }
.text-center { text-align: center !important; }
.fw-bold { font-weight: bold !important; }

/* Zone repechage (fond noir) */
.header-repechage {
    background: #000 !important;
    color: #fff !important;
    font-weight: bold;
}

/* Bandeaux de domaine */
.bandeau-domaine {
    background: #000 !important;
    color: #fff !important;
    font-weight: bold;
    text-align: left;
    padding-left: 6px !important;
    font-size: 9px;
    text-transform: uppercase;
}

/* Bandeau de sous-domaine */
.bandeau-sous-domaine {
    background: #333 !important;
    color: #fff !important;
    font-weight: bold;
    text-align: left;
    padding-left: 6px !important;
    font-size: 9px;
}

/* Ligne de total de sous-domaine */
.row-sous-total {
    background: #e8e8e8 !important;
    font-weight: bold;
}

/* Ligne de total de domaine */
.row-total-domaine {
    background: #d0d0d0 !important;
    font-weight: bold;
}

/* Séparation épaisse avant récapitulatif */
.recap-sep td {
    border-top: 2px solid #000 !important;
    padding: 0 !important;
    height: 2px;
}

/* ============================================================
   RÉCAPITULATIF
   ============================================================ */
.row-recap td,
.row-place td,
.row-app td,
.row-signature td {
    height: 22px;
    vertical-align: middle;
    font-size: 9px;
}

.row-recap td:first-child,
.row-place td:first-child,
.row-app td:first-child,
.row-signature td:first-child {
    text-align: left;
    font-weight: bold;
    padding-left: 6px;
}

/* Barres verticales dans les colonnes MAX du récapitulatif */
.cell-barres {
    letter-spacing: 1px;
    font-size: 9px;
}

/* Cellules avec slash */
.cell-slash {
    font-size: 9px;
}

/* ============================================================
   SECTION DÉCISIONS
   ============================================================ */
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
    font-size: 9px;
}

.sig-center {
    width: 25%;
    padding-top: 30px;
    font-weight: bold;
    font-size: 9px;
}

.sig-right {
    width: 35%;
    text-align: right;
    font-size: 9px;
}

.sig-right div {
    margin-bottom: 4px;
}

/* ============================================================
   NOTE LÉGALE
   ============================================================ */
.legal-note {
    font-size: 8px;
    text-align: center;
    line-height: 1.5;
    margin-top: 6px;
}

/* ============================================================
   BOUTON IMPRESSION
   ============================================================ */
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

.print-btn:hover {
    background: #000;
}

/* ============================================================
   MEDIA PRINT - CACHER TOUT SAUF LE BULLETIN
   ============================================================ */
@media print {
    /* Cache tout le contenu de la page */
    body * {
        visibility: hidden !important;
    }
    
    /* Affiche seulement le bulletin et tout ce qu'il contient */
    .bulletin-wrapper,
    .bulletin-wrapper * {
        visibility: visible !important;
    }
    
    /* Positionne le bulletin en haut à gauche, pleine largeur */
    .bulletin-wrapper {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        max-width: 100%;
        margin: 0 !important;
        padding: 8px !important;
        border: 2px solid #000 !important;
        box-shadow: none !important;
        background: #fff !important;
    }
    
    /* Cache le bouton d'impression */
    .d-print-none {
        display: none !important;
    }
    
    /* Ajuste la taille du tableau */
    .bulletin-table {
        font-size: 8px !important;
    }
    
    .bulletin-table th,
    .bulletin-table td {
        padding: 1px 2px !important;
    }
    
    /* Évite les sauts de page à l'intérieur du tableau */
    .bulletin-table tr {
        page-break-inside: avoid;
    }
    
    /* Réduit le filigrane */
    .watermark {
        opacity: 0.05 !important;
        width: 35% !important;
    }
}
</style>

<!-- ==================================================================== -->
<!-- JAVASCRIPT IMPRESSION PROPRE                                          -->
<!-- ==================================================================== -->
<script>
/**
 * Ouvre une nouvelle fenêtre avec SEULEMENT le bulletin
 * et lance l'impression automatiquement.
 */
function printBulletin() {
    // Récupère le contenu HTML du bulletin
    var bulletin = document.querySelector('.bulletin-wrapper');
    if (!bulletin) {
        alert('Bulletin non trouvé !');
        return;
    }
    
    // Clone le bulletin pour ne pas modifier l'original
    var clone = bulletin.cloneNode(true);
    
    // Supprime le bouton d'impression du clone
    var btnWrap = clone.querySelector('.print-btn-wrap');
    if (btnWrap) {
        btnWrap.remove();
    }
    
    // Récupère tous les styles CSS du document
    var styles = '';
    var styleSheets = document.styleSheets;
    for (var i = 0; i < styleSheets.length; i++) {
        try {
            var rules = styleSheets[i].cssRules || styleSheets[i].rules;
            for (var j = 0; j < rules.length; j++) {
                styles += rules[j].cssText + '\n';
            }
        } catch (e) {
            // Ignore les cross-origin stylesheets
        }
    }
    
    // Ouvre une nouvelle fenêtre
    var printWindow = window.open('', '_blank', 'width=1000,height=800,scrollbars=yes');
    
    // Écrit le HTML propre
    printWindow.document.write(`
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>Bulletin - ${document.title}</title>
            <style>
                ${styles}
                
                /* Styles spécifiques pour la fenêtre d'impression */
                body {
                    margin: 0;
                    padding: 10px;
                    background: #fff;
                }
                
                .bulletin-wrapper {
                    position: static !important;
                    max-width: 100% !important;
                    margin: 0 auto !important;
                    box-shadow: none !important;
                }
                
                @media print {
                    body { margin: 0; padding: 0; }
                    .bulletin-wrapper {
                        border: 2px solid #000 !important;
                        padding: 8px !important;
                    }
                    .bulletin-table tr {
                        page-break-inside: avoid;
                    }
                }
            </style>
        </head>
        <body>
            ${clone.outerHTML}
            <script>
                // Lance l'impression après chargement complet
                window.onload = function() {
                    setTimeout(function() {
                        window.print();
                    }, 500);
                };
            <\/script>
        </body>
        </html>
    `);
    
    printWindow.document.close();
}
</script>

<!-- ==================================================================== -->
<!-- HTML DU BULLETIN                                                      -->
<!-- ==================================================================== -->

<div class="card border-0 shadow-sm p-4 bulletin-wrapper">
    <!-- Filigrane -->
    <img src="<?= $root_path ?>logo1.png" class="watermark" alt="Filigrane">

    <div class="content-box">

        <!-- ============================================================ -->
        <!-- EN-TÊTE OFFICIEL RDC                                          -->
        <!-- ============================================================ -->
        <div class="header-official">
            <!-- Drapeau + Titre + Emblème -->
            <div class="header-top">
                <img src="<?= $root_path ?>logo1.png" class="flag-img" alt="Drapeau RDC">
                <div class="header-center">
                    REPUBLIQUE DEMOCRATIQUE DU CONGO<br>
                    MINISTERE DE L'EDUCATION NATIONALE<br>
                    ET NOUVELLE CITOYENNETE
                </div>
                <img src="<?= $root_path ?>logo.png" class="emblem-img" alt="Emblème du Ministère">
            </div>

            <!-- N° ID -->
            <div class="header-id-line">
                <span>N° ID.</span>
                <span class="id-boxes">
                    <?php for ($i = 0; $i < 16; $i++): ?>
                        <span class="id-box"></span>
                    <?php endfor; ?>
                </span>
            </div>

            <!-- Province -->
            <div class="header-province">
                PROVINCE EDUCATIONNELLE : 
                <?= b_safe($eleve['province_educationnelle'] ?? '....................................................................................') ?>
            </div>

            <!-- Séparateur -->
            <div class="header-separator"></div>

            <!-- Grille d'infos -->
            <div class="header-info-grid">
                <div class="header-info-left">
                    <div><strong>VILLE</strong> : <?= b_safe($eleve['ville'] ?? '') ?>....................................................................................</div>
                    <div><strong>COMMUNE / TERRITOIRE</strong><sup>(1)</sup> : <?= b_safe($eleve['commune'] ?? '') ?>........................................</div>
                    <div><strong>ECOLE</strong> : <?= b_safe($eleve['nom_ecole'] ?? '') ?>......................................................................................</div>
                    <div><strong>CODE</strong> :
                        <span class="code-boxes">
                            <?php for ($i = 0; $i < 12; $i++): ?>
                                <span class="code-box"></span>
                            <?php endfor; ?>
                        </span>
                    </div>
                </div>
                <div class="header-info-right">
                    <div>
                        <strong>ELEVE</strong> : <?= b_safe(trim(($eleve['nom'] ?? '') . ' ' . ($eleve['postnom'] ?? ''))) ?>
                        ........................ <strong>SEXE</strong> : <?= b_safe($eleve['sexe'] ?? '') ?>..........
                    </div>
                    <div>
                        <strong>NE (E) A</strong> : <?= b_safe($eleve['lieu_naissance'] ?? '') ?>
                        ........................................................................ <strong>LE</strong> : <?= b_safe($eleve['date_naissance'] ?? '') ?>....../....../..........
                    </div>
                    <div>
                        <strong>CLASSE</strong> : <?= b_safe(trim(($eleve['nom_promotion'] ?? '') . ' ' . ($eleve['nom_classe'] ?? ''))) ?>
                        ..........................................................
                    </div>
                    <div>
                        <strong>N° PERM.</strong> :
                        <span class="code-boxes">
                            <?php for ($i = 0; $i < 12; $i++): ?>
                                <span class="code-box"></span>
                            <?php endfor; ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- ============================================================ -->
        <!-- TITRE DU BULLETIN                                             -->
        <!-- ============================================================ -->
        <div class="bulletin-title">
            <?= $titre_bulletin ?>
        </div>

        <!-- ============================================================ -->
        <!-- TABLEAU DES NOTES + RÉCAPITULATIF (UN SEUL TABLEAU)           -->
        <!-- ============================================================ -->
        <table class="bulletin-table">
            <!-- Définition des 16 colonnes -->
            <colgroup>
                <col class="c-branch">
                <col class="c-max">     <col class="c-tj">      <col class="c-tj">
                <col class="c-max-ex">  <col class="c-exam">    <col class="c-total">
                <col class="c-max">     <col class="c-tj">      <col class="c-tj">
                <col class="c-max-ex">  <col class="c-exam">    <col class="c-total">
                <col class="c-total-gen">
                <col class="c-rep">     <col class="c-rep">
            </colgroup>

            <!-- :::::::::::::::::: EN-TÊTES :::::::::::::::::: -->
            <thead>
                <tr>
                    <th rowspan="3" class="c-branch">BRANCHES</th>
                    <th colspan="6">PREMIER SEMESTRE</th>
                    <th colspan="6">SECOND SEMESTRE</th>
                    <th rowspan="3" class="c-total-gen">TOTAL</th>
                    <th colspan="2" class="header-repechage">EXAMEN DE REPECHAGE</th>
                </tr>
                <tr>
                    <th rowspan="2" class="c-max">MAX</th>
                    <th colspan="2">TRAVAUX JOURNALIERS</th>
                    <th rowspan="2" class="c-max-ex">MAX</th>
                    <th rowspan="2" class="c-exam">EXAM.</th>
                    <th rowspan="2" class="c-total">TOTAL</th>
                    <th rowspan="2" class="c-max">MAX</th>
                    <th colspan="2">TRAVAUX JOURNALIERS</th>
                    <th rowspan="2" class="c-max-ex">MAX</th>
                    <th rowspan="2" class="c-exam">EXAM.</th>
                    <th rowspan="2" class="c-total">TOTAL</th>
                    <th rowspan="2" class="header-repechage c-rep">%</th>
                    <th rowspan="2" class="header-repechage c-rep">SIGN.</th>
                </tr>
                <tr>
                    <th class="c-tj">1P</th>
                    <th class="c-tj">2P</th>
                    <th class="c-tj">3P</th>
                    <th class="c-tj">4P</th>
                </tr>
            </thead>

            <!-- :::::::::::::::::: CORPS DU TABLEAU :::::::::::::::::: -->
            <tbody>
                <?php if (empty($rows)): ?>
                    <!-- Aucune note -->
                    <tr>
                        <td colspan="16" style="padding:15px; text-align:center; font-weight:bold;">
                            Aucune branche disponible pour cet élève.
                        </td>
                    </tr>

                <?php elseif ($grouped): ?>
                    <!-- ========== VERSION AVEC DOMAINES / SOUS-DOMAINES ========== -->
                    <?php foreach ($domaines as $nomDomaine => $sousDomaines): ?>
                        
                        <!-- Bandeau Domaine -->
                        <tr>
                            <td colspan="16" class="bandeau-domaine">
                                DOMAINE <?= b_safe($nomDomaine) ?>
                            </td>
                        </tr>

                        <?php foreach ($sousDomaines as $nomSousDomaine => $branches): ?>
                            
                            <!-- Bandeau Sous-domaine (si différent de Général) -->
                            <?php if ($nomSousDomaine !== 'Général'): ?>
                            <tr>
                                <td colspan="16" class="bandeau-sous-domaine">
                                    Sous - domaine des <?= b_safe($nomSousDomaine) ?>
                                </td>
                            </tr>
                            <?php endif; ?>

                            <!-- Lignes de branches -->
                            <?php 
                            $subMaxTJ = 0; $subMaxEX = 0;
                            $subP1 = 0; $subP2 = 0; $subP3 = 0; $subP4 = 0;
                            $subEx1 = 0; $subEx2 = 0;
                            $subT1 = 0; $subT2 = 0; $subTotal = 0;
                            
                            foreach ($branches as $r): 
                                $subMaxTJ += $r['max_tj_semestre'];
                                $subMaxEX += $r['max_ex_semestre'];
                                $subP1 += $r['p1']; $subP2 += $r['p2'];
                                $subP3 += $r['p3']; $subP4 += $r['p4'];
                                $subEx1 += $r['ex_sem1']; $subEx2 += $r['ex_sem2'];
                                $subT1 += $r['t1']; $subT2 += $r['t2']; $subTotal += $r['total'];
                            ?>
                            <tr>
                                <td class="text-left"><?= b_safe($r['nom_branche']) ?></td>
                                <td><?= b_note($r['max_tj_semestre']) ?></td>
                                <td><?= b_note($r['p1']) ?></td>
                                <td><?= b_note($r['p2']) ?></td>
                                <td><?= b_note($r['max_ex_semestre']) ?></td>
                                <td><?= b_note($r['ex_sem1']) ?></td>
                                <td class="fw-bold"><?= b_note($r['t1']) ?></td>
                                <td><?= b_note($r['max_tj_semestre']) ?></td>
                                <td><?= b_note($r['p3']) ?></td>
                                <td><?= b_note($r['p4']) ?></td>
                                <td><?= b_note($r['max_ex_semestre']) ?></td>
                                <td><?= b_note($r['ex_sem2']) ?></td>
                                <td class="fw-bold"><?= b_note($r['t2']) ?></td>
                                <td class="fw-bold"><?= b_note($r['total']) ?></td>
                                <td><?= b_note($r['rep_pourcentage']) ?></td>
                                <td><?= b_safe($r['rep_signature'], '-') ?></td>
                            </tr>
                            <?php endforeach; ?>

                            <!-- Total du sous-domaine -->
                            <tr class="row-sous-total">
                                <td class="text-left fw-bold"><?= b_safe($nomSousDomaine) ?></td>
                                <td class="fw-bold"><?= b_total($subMaxTJ) ?></td>
                                <td class="fw-bold"><?= b_total($subP1) ?></td>
                                <td class="fw-bold"><?= b_total($subP2) ?></td>
                                <td class="fw-bold"><?= b_total($subMaxEX) ?></td>
                                <td class="fw-bold"><?= b_total($subEx1) ?></td>
                                <td class="fw-bold"><?= b_total($subT1) ?></td>
                                <td class="fw-bold"><?= b_total($subMaxTJ) ?></td>
                                <td class="fw-bold"><?= b_total($subP3) ?></td>
                                <td class="fw-bold"><?= b_total($subP4) ?></td>
                                <td class="fw-bold"><?= b_total($subMaxEX) ?></td>
                                <td class="fw-bold"><?= b_total($subEx2) ?></td>
                                <td class="fw-bold"><?= b_total($subT2) ?></td>
                                <td class="fw-bold"><?= b_total($subTotal) ?></td>
                                <td></td>
                                <td></td>
                            </tr>

                        <?php endforeach; ?>
                    <?php endforeach; ?>

                <?php else: ?>
                    <!-- ========== VERSION SIMPLE (LISTE DE BRANCHES) ========== -->
                    <?php foreach ($rows as $r): ?>
                    <tr>
                        <td class="text-left"><?= b_safe($r['nom_branche']) ?></td>
                        <td><?= b_note($r['max_tj_semestre']) ?></td>
                        <td><?= b_note($r['p1']) ?></td>
                        <td><?= b_note($r['p2']) ?></td>
                        <td><?= b_note($r['max_ex_semestre']) ?></td>
                        <td><?= b_note($r['ex_sem1']) ?></td>
                        <td class="fw-bold"><?= b_note($r['t1']) ?></td>
                        <td><?= b_note($r['max_tj_semestre']) ?></td>
                        <td><?= b_note($r['p3']) ?></td>
                        <td><?= b_note($r['p4']) ?></td>
                        <td><?= b_note($r['max_ex_semestre']) ?></td>
                        <td><?= b_note($r['ex_sem2']) ?></td>
                        <td class="fw-bold"><?= b_note($r['t2']) ?></td>
                        <td class="fw-bold"><?= b_note($r['total']) ?></td>
                        <td><?= b_note($r['rep_pourcentage']) ?></td>
                        <td><?= b_safe($r['rep_signature'], '-') ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>

                <!-- :::::::::::::::::: SÉPARATION :::::::::::::::::: -->
                <tr class="recap-sep">
                    <td colspan="16"></td>
                </tr>

                <!-- :::::::::::::::::: RÉCAPITULATIF :::::::::::::::::: -->
                <!-- MAXIMA GÉNÉRAUX -->
                <tr class="row-recap">
                    <td class="text-left fw-bold">MAXIMA GÉNÉRAUX</td>
                    <td class="fw-bold"><?= b_total($sum_max_tj) ?></td>
                    <td class="cell-barres">|</td>
                    <td class="cell-barres">|</td>
                    <td class="fw-bold"><?= b_total($sum_max_ex) ?></td>
                    <td class="cell-barres">|</td>
                    <td class="cell-barres">|</td>
                    <td class="fw-bold"><?= b_total($sum_max_tj) ?></td>
                    <td class="cell-barres">|</td>
                    <td class="cell-barres">|</td>
                    <td class="fw-bold"><?= b_total($sum_max_ex) ?></td>
                    <td class="cell-barres">|</td>
                    <td class="cell-barres">|</td>
                    <td class="fw-bold"><?= b_total($max_general) ?></td>
                    <!-- rowspan=6 sur les colonnes repechage (MAXIMA à CONDUITE) -->
                    <td rowspan="6" colspan="2" style="font-size:8px; text-align:center; vertical-align:top; padding:4px; line-height:1.4;">
                        <div>Le ....../....../20....</div>
                        <div style="font-weight:bold; margin-top:2px;">PASSE (1)</div>
                        <div style="font-weight:bold;">DOUBLE (1)</div>
                        <div style="font-weight:bold; margin-top:2px;">Chef d'Établissement</div>
                        <div>Sceau de l'École</div>
                    </td>
                </tr>

                <!-- TOTAUX -->
                <tr class="row-recap">
                    <td class="text-left fw-bold">TOTAUX</td>
                    <td class="cell-slash">/</td>
                    <td class="fw-bold"><?= b_total($sum_p1) ?></td>
                    <td class="fw-bold"><?= b_total($sum_p2) ?></td>
                    <td class="cell-slash">/</td>
                    <td class="fw-bold"><?= b_total($sum_ex1) ?></td>
                    <td class="fw-bold">-</td>
                    <td class="cell-slash">/</td>
                    <td class="fw-bold"><?= b_total($sum_p3) ?></td>
                    <td class="fw-bold"><?= b_total($sum_p4) ?></td>
                    <td class="cell-slash">/</td>
                    <td class="fw-bold"><?= b_total($sum_ex2) ?></td>
                    <td class="fw-bold">-</td>
                    <td class="fw-bold">-</td>
                </tr>

                <!-- POURCENTAGE -->
                <tr class="row-recap">
                    <td class="text-left fw-bold">POURCENTAGE</td>
                    <td class="cell-slash">/</td>
                    <td class="fw-bold"><?= b_pct($pct_1p) ?></td>
                    <td class="fw-bold"><?= b_pct($pct_2p) ?></td>
                    <td class="cell-slash">/</td>
                    <td class="fw-bold"><?= b_pct($pct_ex1) ?></td>
                    <td class="fw-bold">-</td>
                    <td class="cell-slash">/</td>
                    <td class="fw-bold"><?= b_pct($pct_3p) ?></td>
                    <td class="fw-bold"><?= b_pct($pct_4p) ?></td>
                    <td class="cell-slash">/</td>
                    <td class="fw-bold"><?= b_pct($pct_ex2) ?></td>
                    <td class="fw-bold">-</td>
                    <td class="fw-bold"><?= b_pct($pourcentage) ?></td>
                </tr>

                <!-- PLACE / NBRE D'ÉLÈVES (rang et effectif sur la même ligne) -->
                <tr class="row-place">
                    <td class="text-left fw-bold">PLACE / NBRE D'ÉLÈVES</td>
                    <td class="cell-slash">/</td>
                    <td class="cell-slash">/</td>
                    <td class="cell-slash">/</td>
                    <td class="cell-slash">/</td>
                    <td class="cell-slash">/</td>
                    <td class="cell-slash">/</td>
                    <td class="cell-slash">/</td>
                    <td class="cell-slash">/</td>
                    <td class="cell-slash">/</td>
                    <td class="cell-slash">/</td>
                    <td class="cell-slash">/</td>
                    <td class="cell-slash">/</td>
                    <td class="fw-bold text-center">
                        <span style="float:left; padding-left:4px;">PLACE <?= b_safe($eleve['rang'] ?? '') ?></span>
                        <span style="float:right; padding-right:4px;">EFFECTIF <?= b_safe($eleve['effectif'] ?? '') ?></span>
                    </td>
                    <!-- rowspan du bloc repechage ci-dessus -->
                </tr>

                <!-- APPLICATION -->
                <tr class="row-app">
                    <td class="text-left fw-bold">APPLICATION</td>
                    <td class="cell-slash">/</td>
                    <td class="cell-slash">/</td>
                    <td class="cell-slash">/</td>
                    <td class="cell-slash">/</td>
                    <td class="cell-slash">/</td>
                    <td class="fw-bold"><?= b_safe($eleve['application_sem1'] ?? '') ?></td>
                    <td class="cell-slash">/</td>
                    <td class="cell-slash">/</td>
                    <td class="cell-slash">/</td>
                    <td class="cell-slash">/</td>
                    <td class="cell-slash">/</td>
                    <td class="fw-bold"><?= b_safe($eleve['application_sem2'] ?? '') ?></td>
                    <td class="cell-slash">/</td>
                    <!-- rowspan du bloc repechage ci-dessus -->
                </tr>

                <!-- CONDUITE -->
                <tr class="row-recap">
                    <td class="text-left fw-bold">CONDUITE</td>
                    <td class="cell-slash">/</td>
                    <td class="cell-slash">/</td>
                    <td class="cell-slash">/</td>
                    <td class="cell-slash">/</td>
                    <td class="cell-slash">/</td>
                    <td class="fw-bold"><?= b_safe($eleve['conduite_sem1'] ?? '') ?></td>
                    <td class="cell-slash">/</td>
                    <td class="cell-slash">/</td>
                    <td class="cell-slash">/</td>
                    <td class="cell-slash">/</td>
                    <td class="cell-slash">/</td>
                    <td class="fw-bold"><?= b_safe($eleve['conduite_sem2'] ?? '') ?></td>
                    <td class="cell-slash">/</td>
                    <!-- rowspan du bloc repechage ci-dessus -->
                </tr>

                <!-- SIGNATURE (dernière ligne, pas de rowspan) -->
                <tr class="row-signature">
                    <td class="text-left fw-bold">SIGNATURE</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
            </tbody>
        </table>

        <!-- ============================================================ -->
        <!-- SECTION DÉCISIONS                                             -->
        <!-- ============================================================ -->
        <div class="decision-section">
            <div class="decision-row">
                - L'élève ne pourra passer dans la classe supérieure s'il n'a subi avec succès un examen de repêchage en ..................................................................
            </div>
            <div class="decision-options">
                <div>L'élève passe dans la classe supérieure (1) _______________________________________________________</div>
                <div>L'élève double la classe (1) _______________________________________________________</div>
            </div>

            <div class="signature-row">
                <div class="sig-box">
                    <div class="sig-line">Signature de l'élève</div>
                </div>
                <div class="sig-center">
                    Sceau de l'École
                </div>
                <div class="sig-right">
                    <div>Fait à ____________________, le ___/___/20___</div>
                    <div style="font-weight:bold; margin-top:20px;">Chef d'Établissement</div>
                    <div style="margin-top:4px;">Noms et Signature</div>
                </div>
            </div>
        </div>

        <!-- ============================================================ -->
        <!-- NOTE LÉGALE                                                  -->
        <!-- ============================================================ -->
        <div class="legal-note">
            (1) Biffer la mention inutile.<br>
            <strong>Note importante :</strong> Le bulletin est sans valeur s'il est raturé ou surchargé.<br>
            <em>Interdiction formelle de reproduire ce bulletin sous peine des sanctions prévues par la loi.</em><br>
            <strong>IGE/P/S/007</strong>
        </div>

        <!-- ============================================================ -->
        <!-- BOUTON IMPRESSION (nouvelle fenêtre propre)                  -->
        <!-- ============================================================ -->
        <div class="print-btn-wrap d-print-none">
            <button class="print-btn" onclick="printBulletin()">Imprimer le bulletin</button>
        </div>
    </div>
</div>