<?php
require_once 'auth.php';

if (isLoggedIn()) {
    header('Location: index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (login($email, $password)) {
        header('Location: index.php');
        exit();
    } else {
        $error = "Email ou mot de passe incorrect";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Eco Design</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --couleur-bois: #715308;
            --couleur-bois-clair: #8a6d0b;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .login-card {
            width: 850px; 
            height: 500px; 
            display: flex;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        .login-form {
            width: 400px; 
            padding: 40px;
            background: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .login-image {
            width: 450px; 
            background-image: url('chaise.jpg');
            background-size: cover;
            background-position: center;
        }
        .logo {
            text-align: center;
            margin-bottom: 1.5rem;
        }
        .logo img {
            height: 60px; 
        }
        .form-control {
            height: 45px; 
            border-radius: 8px;
            border: 1px solid #ddd;
            padding-left: 45px;
            font-size: 0.9rem;
        }
        .input-group-text {
            position: absolute;
            z-index: 5;
            height: 45px;
            background: transparent;
            border: none;
        }
        .btn-eco {
            background-color: var(--couleur-bois);
            color: white;
            border: none;
            padding: 10px;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s;
            font-size: 0.9rem;
        }
        .btn-eco:hover {
            background-color: var(--couleur-bois-clair);
        }
        .divider {
            display: flex;
            align-items: center;
            margin: 1rem 0;
            font-size: 0.8rem;
        }
        .divider::before, .divider::after {
            content: "";
            flex: 1;
            border-bottom: 1px solid #dee2e6;
        }
        .divider-text {
            padding: 0 10px;
            color: #6c757d;
        }
        @media (max-width: 900px) {
            .login-card {
                width: 90%;
                height: auto;
                flex-direction: column;
            }
            .login-form, .login-image {
                width: 100%;
            }
            .login-image {
                height: 200px;
                order: -1;
            }
        }
    </style>
</head>
<body style="background-image:url(bois.jpg);background-repeat: no-repeat;background-attachment: fixed;background-size: cover;">
    <div class="login-card">
        <div class="login-form">
            <div class="logo">
                <img src="eco.png" alt="ECO DESIGN">
            </div>
            
            <h2 class="text-center mb-3" style="color: var(--couleur-bois); font-size: 1.5rem;">Connectez-vous</h2>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-danger py-2 mb-3" style="font-size: 0.9rem;"><?= $error ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="mb-3 position-relative">
                    <i class="fas fa-envelope input-group-text"></i>
                    <input type="email" class="form-control ps-5" id="email" name="email" placeholder="Email" required>
                </div>
                
                <div class="mb-3 position-relative">
                    <i class="fas fa-lock input-group-text"></i>
                    <input type="password" class="form-control ps-5" id="password" name="password" placeholder="Mot de passe" required>
                </div>
                
                <div class="d-flex justify-content-between mb-3 align-items-center">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="remember" style="width: 16px; height: 16px;">
                        <label class="form-check-label" for="remember" style="font-size: 0.9rem;">Se souvenir</label>
                    </div>
                    <a href="forgot-password.php" class="text-decoration-none" style="color: var(--couleur-bois); font-size: 0.9rem;">
                        Mot de passe oublié?
                    </a>
                </div>
                
                <button type="submit" class="btn btn-eco w-100 mb-2">
                    <i class="fas fa-sign-in-alt me-2"></i>Connexion
                </button>
                
                <div class="divider">
                    <span class="divider-text">OU</span>
                </div>
                
                <div class="text-center" style="font-size: 0.9rem;">
                    <p>Nouveau compte? <a href="register.php" style="color: var(--couleur-bois);">S'inscrire</a></p>
                </div>
            </form>
        </div>
        
        <div class="login-image"></div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>