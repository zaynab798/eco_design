<?php
require_once 'auth.php';
;

if (!isLoggedIn()) {
    header('Location: login.php');
    exit();
}
require_once 'connexion.php';

if (isset($_GET['supprimer'])) {
    $id = $_GET['supprimer'];
    $stmt = $connexion->prepare("DELETE FROM projets WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $_SESSION['user']['id']]);
    header('Location: projets.php');
    exit();
}

if (isset($_SESSION['success'])) {
    echo '<div class="alert alert-success">'.$_SESSION['success'].'</div>';
    unset($_SESSION['success']);
}

$stmt = $connexion->prepare("SELECT * FROM projets WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user']['id']]);
$projets = $stmt->fetchAll();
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
        <h2>Mes Projets</h2>
        
        <?php if (empty($projets)): ?>
            <div class="alert alert-info">Vous n'avez aucun projet pour le moment.</div>
        <?php else: ?>
            <div class="row">
                <?php foreach ($projets as $projet): ?>
                    <div class="col-md-6 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($projet['titre']) ?></h5>
                                <p class="card-text"><?= nl2br(htmlspecialchars($projet['description'])) ?></p>
                                <p class="text-muted small">Créer le: <?= $projet['created_at'] ?></p>
                                
                                <div class="d-flex justify-content-between">
                                    <a href="modifier-projet.php?id=<?= $projet['id'] ?>" class="btn btn-primary">
                                        <i class="fas fa-edit"></i> Modifier
                                    </a>
                                    <a href="projets.php?supprimer=<?= $projet['id'] ?>" class="btn btn-danger" 
                                       onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce projet ?');">
                                        <i class="fas fa-trash"></i> Supprimer
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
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