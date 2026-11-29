<nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-dark sidebar collapse min-vh-100 pt-3 border-top border-secondary">
    <div class="position-sticky sidebar-sticky">
        <ul class="nav flex-column project-sidebar">
            <?php 
            $role = $_SESSION['user_role'] ?? 'guest';
            
            // Fonction pour savoir quelle page est active
            $isActive = function($path) {
                $current = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
                return str_contains($current, $path) ? 'bg-secondary text-white' : 'text-white';
            };
            ?>

            <?php if (in_array($role, ['admin', 'prefet'])): ?>
                <li class="nav-item mb-2">
                    <a class="nav-link py-2 px-3 d-block rounded <?= $isActive('admin/dashboard') ?>" href="<?= BASE_URL ?>admin/dashboard">
                        <i class="fa-solid fa-gauge me-2 text-warning"></i> Tableau de bord
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a class="nav-link py-2 px-3 d-block rounded <?= $isActive('admin/saisir_notes') ?>" href="<?= BASE_URL ?>admin/saisir_notes">
                        <i class="fa-solid fa-pen-to-square me-2 text-warning"></i> Encodage des Notes
                    </a>
                </li>
            <?php endif; ?>

            <?php if ($role === 'eleve'): ?>
                <li class="nav-item mb-2">
                    <a class="nav-link py-2 px-3 d-block rounded <?= $isActive('eleve/mon_espace') ?>" href="<?= BASE_URL ?>eleve/mon_espace">
                        <i class="fa-solid fa-user me-2 text-info"></i> Mon espace
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a class="nav-link py-2 px-3 d-block rounded <?= $isActive('eleve/mon_bulletin') ?>" href="<?= BASE_URL ?>eleve/mon_bulletin">
                        <i class="fa-solid fa-file-lines me-2 text-info"></i> Mon bulletin
                    </a>
                </li>
            <?php endif; ?>

            <?php if ($role === 'admin'): ?>
                <hr class="text-secondary my-2">
                <div class="text-muted px-3 small fw-bold text-uppercase mb-2">Administration</div>
                <li class="nav-item mb-2">
                    <a class="nav-link py-2 px-3 d-block rounded <?= $isActive('admin/structures') ?>" href="<?= BASE_URL ?>admin/structures">
                        <i class="fa-solid fa-sitemap me-2 text-info"></i> Structures
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a class="nav-link py-2 px-3 d-block rounded <?= $isActive('admin/inscrire_eleve') ?>" href="<?= BASE_URL ?>admin/inscrire_eleve">
                        <i class="fa-solid fa-user-plus me-2 text-info"></i> Inscrire un élève
                    </a>
                </li>
                <!-- CORRECTION : Maintenant pointe vers parametres.php pour séparer la config de structures -->
                <li class="nav-item mb-2">
                    <a class="nav-link py-2 px-3 d-block rounded <?= $isActive('admin/parametres') ?>" href="<?= BASE_URL ?>admin/parametres">
                        <i class="fa-solid fa-sliders me-2 text-info"></i> Configuration
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a class="nav-link py-2 px-3 d-block rounded <?= $isActive('admin/sauvegarder') ?>" href="<?= BASE_URL ?>admin/sauvegarder">
                        <i class="fa-solid fa-database me-2 text-success"></i> Sauvegarde
                    </a>
                </li>
            <?php endif; ?>

            <hr class="text-secondary my-3">
            <li class="nav-item">
                <a class="nav-link text-danger py-2 px-3 d-block rounded fw-bold" href="<?= BASE_URL ?>auth/logout">
                    <i class="fa-solid fa-power-off me-2"></i> Quitter la session
                </a>
            </li>
        </ul>
    </div>
</nav>