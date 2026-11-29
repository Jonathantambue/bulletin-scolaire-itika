<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ITIKA - Système de Gestion des Bulletins</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    
    <link href="<?= BASE_URL ?>public/css/style.css" rel="stylesheet">

    <style>
        @media print {
            /* On masque tout ce qui ne sert pas au bulletin */
            body * { visibility: hidden; }
            #bulletin-content, #bulletin-content * { visibility: visible; }
            
            /* On centre le contenu du bulletin pour l'impression */
            #bulletin-content {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }
            /* On masque les boutons et la navigation */
            .navbar, .d-print-none, .sidebar { display: none !important; }
            
            /* Ajustement du design pour le papier */
            #bulletin-content { border: none !important; padding: 0 !important; }
            .table-bordered { border: 1px solid #000 !important; }
        }
    </style>
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm d-print-none">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="#">
                <i class="fa-solid fa-graduation-cap text-warning me-2"></i> ITIKA BULLETIN
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav align-items-center">
                    <li class="nav-item me-3">
                        <span class="nav-link text-light">
                            <i class="fa-solid fa-user-circle me-1"></i> 
                            <strong><?php echo $_SESSION['user_nom'] ?? 'Utilisateur'; ?></strong> 
                            (<span class="badge bg-secondary"><?php echo ucfirst($_SESSION['user_role'] ?? 'Admin'); ?></span>)
                        </span>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-sm btn-danger" href="<?= BASE_URL ?>auth/logout">
                            <i class="fa-solid fa-right-from-bracket me-1"></i> Déconnexion
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">