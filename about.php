<?php
require_once 'auth.php';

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
<body style="background-image:url(bois.jpg);background-repeat: no-repeat;
background-attachment: fixed;background-size: cover;">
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
   <div class="container text-center">
    <h2 style="color: rgb(48, 30, 3);"><b>Nos Services</b></h2>
    <div class="row g-4">
        <div class="col-md-4 text-center">
            <img src="s1.jpg" width="77%" height="60%" class="rounded-circle mb-2" alt="service1">
            <h5 style="color: rgb(105, 82, 24);">Conception Mobilier</h5>
            <p class="text-muted"><h6 style="color: black;">c'est un processus créatif et 
            technique de création et de fabrication de meubles. Cela inclut l'élaboration de plans, 
            la sélection des matériaux, le design fonctionnel et esthétique, ainsi que la production des pièces.</h6></p>
        </div>
        <div class="col-md-4 text-center">
            <img src="s2.jpg"  width="77%" height="60%" class="rounded-circle mb-2" alt="service2">
            <h5 style="color: rgb(105, 82, 24);">Aménagement intérieur/extérieur</h5>
            <p class="text-muted"><h6 style="color: black;">concerne la conception et l'organisation 
                des espaces extérieurs et interieurs  tels que les bureaux,cuisines,jardins,terrasses...</h6></p>
        </div>
        <div class="col-md-4 text-center">
            <img src="s3.jpg"  width="77%" height="60%" class="rounded-circle mb-2" alt="service3">
            <h5 style="color: rgb(105, 82, 24);">éléments décoratifs</h5>
            <p class="text-muted"><h6 style="color: black;"> Ce sont des  objets, 
                accessoires ou détails visuels utilisés pour embellir un espace ou un objet,
                 en apportant une touche esthétique et en créant une ambiance particulière</h6></p>
        </div>
    </div>
   </div>
   <div class="container text-center">
    <h2 style="color: rgb(48, 30, 3);"><b>Nos Contacts</b></h2>
    <p><strong style="color: rgb(132, 118, 95);">Adresse:</strong> <a href="mailto:ecodesignkairouan@gmail.com" style="color: black;">ecodesignkairouan@gmail.com</a></p>
    <p><strong style="color: rgb(132, 118, 95);">Téléphone:</strong> +216 94 416 966</p>
    <p>
        <strong style="color: rgb(132, 118, 95);">Localisation:</strong>
        <a href="https://www.google.com/maps/search/?api=1&query=Rue+des+oliviers+Cité+Mansoura+Kairouan+3100+Kairouan+Tunisie" 
           target="_blank" 
           style="color: black; text-decoration: underline;">
            Rue des oliviers Cité Mansoura Kairouan 3100 Kairouan, Tunisie
        </a>
    </p>
</div>
   <div class="container text-center">
    <h2 style="color: rgb(48, 30, 3);"><b>Nos Horaires</b></h2>
    <table border="4" align="center" cellpadding="10"cellspacing="0"width="50%">
        <tr>
            <th>Jour</th>
            <th>Debut</th>
            <th>Fin</th>
        </tr>
        <tr>
            <td>Lundi</td>
            <td>08:00</td>
            <td>16:00</td>
        </tr>
        <tr>
            <td>Mardi</td>
            <td>08:00</td>
            <td>16:00</td>
        </tr>
        <tr>
            <td>Mercredi</td>
            <td>08:00</td>
            <td>16:00</td>
        </tr>
        <tr>
            <td>Jeudi</td>
            <td>08:00</td>
            <td>16:00</td>
        </tr>
        <tr>
            <td>Vendredi</td>
            <td>08:00</td>
            <td>16:00</td>
        </tr>
        <tr>
            <td>Samedi</td>
            <td>08:00</td>
            <td>14:00</td>
        </tr>
        <tr>
            <td>Dimanche</td>
            <td colspan="2" style="color: red;">Fermé</td>
        </tr>

    </table>
    <footer class="text-white mt-5 p-3" style="background-color:rgb(174, 122, 58); width: 100%;">
        <div class="container text-center" style="color: rgb(101, 63, 16);">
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
