<?php
require_once 'auth.php';

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ECO DESIGN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
    
<body style="background-image: url(wood.jpg);background-repeat: no-repeat;background-attachment: fixed;background-size: cover;">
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
        <div class="text">
            <table border="0" cellspacing="2" style="width: 90%;">
                <tr>
                    <th rowspan="2">
                        <p style="margin: 0;">
                            <h4><b>ECO DESIGN</b></h4>
                            <h1><b style="color: rgb(75, 51, 8);">YOU</b><b> DREAM IT</b></h1>
                            <h1><b style="color: rgb(75, 51, 8);">WE</b><b> DESIGN IT</b></h1>
                            <h4><b>AVEC NOUS</b></h4>
                            <h1><b style="color: rgb(75, 51, 8);"> LES RÊVES</b><b> DEVIENNENT...</b></h1>
                            <h1><b style="color: rgb(75, 51, 8);">RÉALITÉ</b></h1>
                        </p>
                    </th>
                    <th style="text-align: right; vertical-align: top;">
                        <img src="r1.3.jpg" alt="exemple" width="47%" height="4%" class="img-fluid my-4">
                    </th>
                </tr>
                <tr>
                    <th style="text-align: center;">
                        <a href="https://youtu.be/w8_RzfI-LXw?si=3WM3s-aKJKuP8Wd-" class="btn btn-primary btn-lg" target="_blank"
                         style="margin-left: 53%; background-color: rgb(178, 123, 41); border-bottom-color:rgb(178, 123, 41);
                         border-top-color:rgb(178, 123, 41);
                         border-right-color:rgb(178, 123, 41);border-left-color:rgb(178, 123, 41);">Découvrez les tendances 2024</a>
                    </th>
                </tr>
            </table>
        </div>
        <div class="container mt-5">
            <div class="row">
                <div class="col-md-4">
                    <div class="card">
                      <img src="graphe.jpg" alt="">
                    </div>

                </div>
                <div class="col-md-5">
                    <h4 style="color: rgb(47, 37, 16);"><b>ECO-DESIGN</b></h4>
                    <h3>L'impossible devient</h3>
                    <p><h2><span style="    text-decoration: none;
                        background-image: linear-gradient(#715308, #715308);
                        background-position: 0 90%;
                        background-repeat: repeat-x;
                        background-size: 10px 10px;"><b>POSSIBLE</b></span></h2>
                    </p>
                    <p><h5>Ce projet a été fondé en 2016 à Kairouan par M. Naoufel Khribi.
                         Son objectif est de créer un pont entre les rêves et la réalité dans le domaine des meubles et du design</h5>
                    </p>
                    

                </div>
            </div>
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

    
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
 </body>
</html>

