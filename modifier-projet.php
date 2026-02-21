<?php
require_once 'auth.php';
;

if (!isLoggedIn()) {
    header('Location: login.php');
    exit();
}
require_once 'connexion.php';

$id = $_GET['id'] ?? 0;
$stmt = $connexion->prepare("SELECT * FROM projets WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $_SESSION['user']['id']]);
$projet = $stmt->fetch();

if (!$projet) {
    header('Location: projets.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $description = $_POST['description'];
    
    $stmt = $connexion->prepare("UPDATE projets SET description = ? WHERE id = ?");
    $stmt->execute([$description, $id]);
    
    header('Location: projets.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>À Propos - Eco Design</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body style="background-image:url(bois.jpg);background-repeat: no-repeat;background-attachment: fixed;background-size: cover;">
<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: rgb(83, 50, 9);">
    <div class="container-fluid">
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <img src="eco.png" alt="ECO-DESIGN" width="80" height="30" class="me-2">
            <span style="color: rgb(6, 5, 5); font-size: small;"><i>Kairouan</i></span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Accueil</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="about.php">A Propos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="blog.php">Blog</a>
                </li>
                
                <?php if (isLoggedIn()): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="personalise.php">Personnalisation</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="demande.php">Demande de projet</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="projets.php">Mes Projets</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Déconnexion</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Connexion</a>
                    </li>
                <?php endif; ?>
            </ul>
            
            <form class="d-flex align-items-center" action="recherche.php" method="get">
                <div class="input-group">
                    <input class="form-control" type="search" name="q" placeholder="Recherche">
                    <button class="btn btn-outline-light" type="submit">Rechercher</button>
                </div>
            </form>
        </div>
    </div>
</nav>
    <div class="container mt-4">
            <h2>Modifier le projet</h2>
            
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Titre</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars($projet['titre']) ?>" readonly>
                </div>
                
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="5" required><?= 
                        htmlspecialchars($projet['description']) ?></textarea>
                </div>
                <div class="mb-3">
                    <input type="datetime-local" class="form-control" id="callback" name="callback" 
                    value="<?= $_POST['callback'] ?? '' ?>">
                </div>
                
                <button type="submit" class="btn btn-primary">Enregistrer</button>
                <a href="projets.php" class="btn btn-secondary">Annuler</a>
            </form>
    </div>
        <footer class="text-white mt-5 p-3" style="background-color:rgb(174, 122, 58);">
            <div class="container text-center" style="color: rgb(101, 63, 16); background-color: rgb(174, 122, 58);">
                <p>© ECO-DESIGN.Une société où vos rêves deviennent réalité.</p>
                <div class="social-media">
                    <a href="https://www.facebook.com/eco.design.kairouan" target="_blank" class="social-icon" 
                    style="color: rgb(129, 56, 7);">
                    <i class="fab fa-facebook-square"></i> Facebook
                    </a>
                    <a href="https://www.instagram.com/eco.design.kairouan/" target="_blank" class="social-icon" 
                    style="color:rgb(129, 56, 7);">
                    <i class="fab fa-instagram"></i> Instagram
                    </a>
        
                </div>
            </div>
        </footer>
</body>
</html>