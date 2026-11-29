<?php
/**
 * Vue : Espace personnel de l'élève connecté (Version sécurisée)
 */
// Utilisation de l'opérateur de coalescence ?? pour éviter les erreurs si la clé est manquante
$profil = $data['profil'] ?? [];
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fa-solid fa-user-graduate text-primary me-2"></i>Mon Espace Élève</h1>
    <span class="badge bg-dark p-2 fs-6 shadow-sm">
        <i class="fa-solid fa-hashtag me-1 text-warning"></i> Matricule : <strong><?php echo htmlspecialchars($profil['matricule'] ?? 'N/A'); ?></strong>
    </span>
</div>

<div class="row g-4">
    
    <!-- 1. BLOC GAUCHE : CARTE DE PROFIL & TÉLÉCHARGEMENT BULLETIN -->
    <div class="col-12 col-lg-7">
        <div class="card border-0 bg-white shadow-sm rounded-3 overflow-hidden mb-4">
            <div class="card-header bg-primary text-white py-3">
                <h5 class="card-title mb-0 fw-bold">
                    <i class="fa-solid fa-id-badge me-2 text-warning"></i>Informations d'Inscription
                </h5>
            </div>
            <div class="card-body p-4">
                <div class="row align-items-center mb-4">
                    <div class="col-auto">
                        <div class="bg-light text-primary rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 70px; height: 70px;">
                            <i class="fa-solid fa-graduation-cap fa-2x"></i>
                        </div>
                    </div>
                    <div class="col">
                        <h4 class="fw-bold mb-1 text-dark">
                            <?php echo htmlspecialchars(($profil['nom'] ?? '') . ' ' . ($profil['postnom'] ?? '') . ' ' . ($profil['prenom'] ?? '')); ?>
                        </h4>
                        <span class="badge bg-success-subtle text-success border border-success border-opacity-25 py-1.5 px-3 rounded-pill fw-bold">
                            <?php echo htmlspecialchars($profil['nom_classe'] ?? 'Classe non définie'); ?>
                        </span>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-borderless align-middle mb-0">
                        <tbody>
                            <tr class="border-bottom border-light">
                                <td class="text-muted small fw-bold py-2.5" style="width: 35%;">Niveau / Promotion</td>
                                <td class="text-dark fw-semibold py-2.5"><?php echo htmlspecialchars($profil['nom_promotion'] ?? 'Non défini'); ?></td>
                            </tr>
                            <tr class="border-bottom border-light">
                                <td class="text-muted small fw-bold py-2.5">Option d'Études</td>
                                <td class="text-dark fw-semibold py-2.5"><?php echo htmlspecialchars($profil['nom_option'] ?? 'Non défini'); ?></td>
                            </tr>
                            <tr>
                                <td class="text-muted small fw-bold py-2.5">Sexe</td>
                                <td class="text-dark fw-semibold py-2.5"><?php echo isset($profil['sexe']) ? ($profil['sexe'] === 'M' ? 'Masculin' : 'Féminin') : 'Non renseigné'; ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <hr class="text-secondary my-4">

                <!-- BOUTON D'ACCÈS AU BULLETIN -->
                <div class="bg-light p-3 rounded-3 d-flex flex-wrap justify-content-between align-items-center">
                    <div>
                        <h6 class="fw-bold text-dark mb-1"><i class="fa-solid fa-file-invoice text-primary me-2"></i>Mon Bulletin Annuel</h6>
                        <small class="text-muted">Consultez ou imprimez vos points en temps réel.</small>
                    </div>
                    <?php if (isset($profil['id'])): ?>
                        <a href="/itika-bulletin/bulletin/voir/<?php echo $profil['id']; ?>/<?php echo $_SESSION['annee_scolaire_id'] ?? 0; ?>" 
                           target="_blank" class="btn btn-primary fw-bold px-4 py-2 mt-2 mt-sm-0 shadow-sm">
                            <i class="fa-solid fa-eye me-2"></i>Afficher mon Bulletin
                        </a>
                    <?php else: ?>
                        <span class="text-danger fw-bold">Données introuvables</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. BLOC DROIT : CHANGEMENT DE MOT DE PASSE SÉCURISÉ -->
    <div class="col-12 col-lg-5">
        <div class="card border-0 bg-white shadow-sm rounded-3">
            <div class="card-header bg-dark text-white py-3">
                <h5 class="card-title mb-0 fw-bold">
                    <i class="fa-solid fa-shield-halved me-2 text-warning"></i>Sécurité du Compte
                </h5>
            </div>
            <div class="card-body p-4">
                <form action="/itika-bulletin/eleve/updatePassword" method="POST">
                    <div class="mb-3">
                        <label for="old_password" class="form-label small fw-bold text-muted">Mot de passe actuel</label>
                        <input type="password" name="old_password" id="old_password" class="form-control text-center" placeholder="••••••••" required>
                    </div>
                    <div class="mb-3">
                        <label for="new_password" class="form-label small fw-bold text-muted">Nouveau mot de passe</label>
                        <input type="password" name="new_password" id="new_password" class="form-control text-center" placeholder="Minimum 6 caractères" required>
                    </div>
                    <div class="mb-4">
                        <label for="confirm_password" class="form-label small fw-bold text-muted">Confirmer le nouveau mot de passe</label>
                        <input type="password" name="confirm_password" id="confirm_password" class="form-control text-center" placeholder="••••••••" required>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-outline-dark fw-bold">
                            <i class="fa-solid fa-key me-2 text-warning"></i>Mettre à jour le mot de passe
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>