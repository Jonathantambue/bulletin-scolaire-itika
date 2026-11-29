<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - ITIKA BULLETIN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            background: #ffffff;
        }
        .login-header {
            background-color: #1e3c72;
            color: #ffffff;
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
            text-align: center;
            padding: 2rem;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            
            <?php 
            // Inclusion temporaire de la classe App si non incluse par le routeur
            if (class_exists('App')) {
                App::displayFlash(); 
            }
            ?>

            <div class="card login-card">
                <div class="login-header">
                    <i class="fa-solid fa-graduation-cap fa-3x mb-2 text-warning"></i>
                    <h3 class="fw-bold mb-0">ITIKA BULLETIN</h3>
                    <small class="text-white-50">Gestion Institutionnelle des Bulletins</small>
                </div>
                <div class="card-body p-4">
                    
                    <form action="/auth/login" method="POST">
                        
                        <div class="mb-3">
                            <label for="username" class="form-label fw-bold text-secondary">
                                <i class="fa-solid fa-user me-1"></i> Identifiant ou Matricule
                            </label>
                            <input type="text" class="form-control form-control-lg text-center" 
                                   id="username" name="username" 
                                   placeholder="Ex: Admin, Prefet ou Mat-2026" required autocomplete="off">
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label fw-bold text-secondary">
                                <i class="fa-solid fa-lock me-1"></i> Mot de passe
                            </label>
                            <input type="password" class="form-control form-control-lg text-center" 
                                   id="password" name="password" 
                                   placeholder="••••••••" required>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-lg text-white fw-bold" style="background-color: #1e3c72;">
                                <i class="fa-solid fa-right-to-bracket me-2"></i> Se connecter
                            </button>
                        </div>
                    </form>

                </div>
                <div class="card-footer text-center bg-light border-0 py-3 rounded-bottom">
                    <span class="text-muted small">Option Informatique de Gestion | <strong class="text-primary">ISES KANANGA</strong></span>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>