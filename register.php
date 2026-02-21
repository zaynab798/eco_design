<?php
require_once 'auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'] ?? '';
    $prenom = $_POST['prenom'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (empty($nom) || empty($email) || empty($password)) {
        $error = "Tous les champs sont obligatoires";
    } else {
        require_once 'connexion.php';
        
        try {
            $check = $connexion->prepare("SELECT id FROM users WHERE email = ?");
            $check->execute([$email]);
            
            if ($check->fetch()) {
                $error = "Cet email est déjà utilisé";
            } else {
                $hashed = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $connexion->prepare("INSERT INTO users (nom, prenom, email, password) VALUES (?, ?, ?, ?)");
                
                if ($stmt->execute([$nom, $prenom, $email, $hashed])) {
                    if (login($email, $password)) {
                        header("Location: index.php");
                        exit();
                    }
                } else {
                    $error = "Erreur lors de l'inscription";
                }
            }
        } catch (PDOException $e) {
            $error = "Erreur technique: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Eco Design</title>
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
        .register-card {
            width: 850px;
            height: 500px;
            display: flex;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        .register-image {
            width: 450px;
            background-image: url('chaise2.jpg');
            background-size: cover;
            background-position: center;
        }
        .register-form {
            width: 400px;
            padding: 40px;
            background: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .logo {
            text-align: center;
            margin-bottom: 0.8rem;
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
            .register-card {
                width: 90%;
                height: auto;
                flex-direction: column;
            }
            .register-form, .register-image {
                width: 100%;
            }
            .register-image {
                height: 200px;
            }
        }
    </style>
</head>
<body style="background-image:url(bois.jpg);background-repeat: no-repeat;background-attachment: fixed;background-size: cover;">

    <div class="register-card">
        <div class="register-image"></div>
        
        <div class="register-form">
            <div class="logo">
                <img src="eco.png" alt="ECO DESIGN">
            </div>
            
            <h2 class="text-center mb-3" style="color: var(--couleur-bois); font-size: 1.5rem;">Créez votre compte</h2>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-danger py-2 mb-3" style="font-size: 0.9rem;"><?= $error ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="mb-3 position-relative">
                    <i class="fas fa-user input-group-text"></i>
                    <input type="text" class="form-control ps-5" id="nom" name="nom" placeholder="Nom" required>
                </div>
                
                <div class="mb-3 position-relative">
                    <i class="fas fa-user input-group-text"></i>
                    <input type="text" class="form-control ps-5" id="prenom" name="prenom" placeholder="Prénom" required>
                </div>
                
                <div class="mb-3 position-relative">
                    <i class="fas fa-envelope input-group-text"></i>
                    <input type="email" class="form-control ps-5" id="email" name="email" placeholder="Email" required>
                </div>
                
                <div class="mb-3 position-relative">
                    <i class="fas fa-lock input-group-text"></i>
                    <input type="password" class="form-control ps-5" id="password" name="password" placeholder="Mot de passe" required>
                </div>
                
                <button type="submit" class="btn btn-eco w-100 mb-2">
                    <i class="fas fa-user-plus me-2"></i>S'inscrire
                </button>
                
                <div class="divider">
                    <span class="divider-text">OU</span>
                </div>
                
                <div class="text-center" style="font-size: 0.9rem;">
                    <p>Déjà un compte? <a href="login.php" style="color: var(--couleur-bois);">Connectez-vous</a></p>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>