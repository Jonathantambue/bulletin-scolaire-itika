<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
    
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-4 mb-3 border-bottom">
        <h1 class="h2"><i class="fa-solid fa-chart-line text-primary me-2"></i>Tableau de bord</h1>
        <span class="badge bg-primary p-2 fs-6 shadow-sm">
            <i class="fa-solid fa-calendar-days me-1"></i> Année : <strong><?= htmlspecialchars($data['annee_active'] ?? 'Non définie') ?></strong>
        </span>
    </div>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 g-4 mb-4">
        <?php
        // Sécurisation : on extrait le nombre si c'est un tableau, sinon on affiche la valeur
        $t_bulletins = is_array($data['total_bulletins']) ? count($data['total_bulletins']) : ($data['total_bulletins'] ?? 0);
        
        $stats = [
            ['Élèves Inscrits', $data['total_eleves'] ?? 0, 'fa-user-graduate', 'bg-primary'],
            ['Total Classes', $data['total_classes'] ?? 0, 'fa-chalkboard-user', 'bg-info'],
            ['Options', $data['total_options'] ?? 0, 'fa-layer-group', 'bg-success'],
            ['Bulletins', $t_bulletins, 'fa-id-card-clip', 'bg-warning']
        ];
        
        foreach ($stats as $stat) : ?>
            <div class="col">
                <div class="card h-100 border-0 shadow-sm p-3 d-flex flex-row align-items-center">
                    <div class="p-3 <?= $stat[3] ?> bg-opacity-10 rounded-3 text-<?= str_replace('bg-', '', $stat[3]) ?> me-3">
                        <i class="fa-solid <?= $stat[2] ?> fa-lg"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-0 small text-uppercase fw-bold"><?= $stat[0] ?></h6>
                        <h3 class="fw-bold mb-0"><?= $stat[1] ?></h3>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="row g-4">
        <div class="col-12 col-lg-4">
            <div class="card border-0 shadow-sm p-4 h-100">
                <h5 class="fw-bold mb-4"><i class="fa-solid fa-pie-chart text-warning me-2"></i>Rendement Global</h5>
                <canvas id="chartTauxReussite" style="max-height: 250px;"></canvas>
            </div>
        </div>
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm p-4 h-100">
                <h5 class="fw-bold mb-4"><i class="fa-solid fa-chart-bar text-info me-2"></i>Moyenne par Option</h5>
                <canvas id="chartMoyenneOptions" style="max-height: 250px;"></canvas>
            </div>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const currentAnneeId = <?= (int)($_SESSION['annee_scolaire_id'] ?? 1); ?>;
    const baseUrl = "<?= BASE_URL ?>"; 

    fetch(`${baseUrl}stat/getTauxReussiteEchecAjax/${currentAnneeId}`)
        .then(res => res.json())
        .then(data => {
            new Chart(document.getElementById('chartTauxReussite'), {
                type: 'doughnut',
                data: {
                    labels: ['Réussite', 'Échec'],
                    datasets: [{ data: [data.reussite ?? 0, data.echec ?? 0], backgroundColor: ['#198754', '#dc3545'] }]
                }
            });
        });

    fetch(`${baseUrl}stat/getMoyenneParOptionAjax/${currentAnneeId}`)
        .then(res => res.json())
        .then(data => {
            if (Array.isArray(data)) {
                new Chart(document.getElementById('chartMoyenneOptions'), {
                    type: 'bar',
                    data: {
                        labels: data.map(i => i.nom_option),
                        datasets: [{ label: 'Moyenne', data: data.map(i => i.moyenne_points), backgroundColor: '#0d6efd' }]
                    }
                });
            }
        });
});
</script>