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
    <style>
        .image-cont {
          width: 100%; 
          height: 200px; 
          object-fit: cover; 
        }
        .slide-cont{
            width: 50%;
            height: 10%;
        }
      </style>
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
    <main class="container mt-4">
        <div class="row mb-4">
            <div class="col-md-4">
                <img src="r1.jpg" alt="realisation"  class="image-cont img-fluid img-thumbnail">
            </div>
            <div class="col-md-4">
                <img src="r2.jpg" alt="realisation"  class="image-cont img-fluid img-thumbnail">
            </div>
            <div class="col-md-4">
                <img src="r3.jpg" alt="realisation" class="image-cont img-fluid img-thumbnail">
            </div>
        </div>
        <div class="row mb-4">
            <div class="col-md-4">
                <img src="r4.jpg" alt="realisation"  class="image-cont img-fluid img-thumbnail">
            </div>
            <div class="col-md-4">
                <img src="r5.jpg" alt="realisation"  class="image-cont img-fluid img-thumbnail">
            </div>
            <div class="col-md-4">
                <img src="r6.jpg" alt="realisation" class="image-cont img-fluid img-thumbnail">
            </div>
        </div>
        <div class="row mb-4">
            <div class="col-md-4">
                <img src="r7.jpg" alt="realisation" class="image-cont img-fluid img-thumbnail">
            </div>
            <div class="col-md-4">
                <img src="r8.jpg" alt="realisation" class="image-cont img-fluid img-thumbnail">
            </div>
            <div class="col-md-4">
                <img src="r9.jpg" alt="realisation"  class="image-cont img-fluid img-thumbnail">
            </div>
        </div>
        <div class="row mb-4">
            <div class="col-md-4">
                <img src="r11.jpg" alt="realisation"  class="image-cont img-fluid img-thumbnail">
            </div>
            <div class="col-md-4">
                <img src="r1.2.jpg" alt="realisation"  class="image-cont img-fluid img-thumbnail">
            </div>
            <div class="col-md-4">
                <img src="r1.4.jpg" alt="realisation"  class="image-cont img-fluid img-thumbnail">
            </div>
        </div>
        <div class="row mb-4">
            <div class="col-md-4">
                <img src="b1.jpg" alt="realisation"  class="image-cont img-fluid img-thumbnail">
            </div>
            <div class="col-md-4">
                <img src="b2.jpg" alt="realisation" class="image-cont img-fluid img-thumbnail">
            </div>
            <div class="col-md-4">
                <img src="b3.jpg" alt="realisation" class="image-cont img-fluid img-thumbnail">
            </div>
        </div>
        <div class="row mb-4">
            <div class="col-md-4">
                <img src="b4.jpg" alt="realisation"  class="image-cont img-fluid img-thumbnail">
            </div>
            <div class="col-md-4">
                <img src="b5.jpg" alt="realisation"  class="image-cont img-fluid img-thumbnail">
            </div>
            <div class="col-md-4">
                <img src="b6.jpg" alt="realisation"  class="image-cont img-fluid img-thumbnail">
            </div>
        </div>
        <div class="row mb-4">
            <div class="col-md-4">
                <img src="b7.jpg" alt="realisation"  class="image-cont img-fluid img-thumbnail">
            </div>
            <div class="col-md-4">
                <img src="b8.jpg" alt="realisation"  class="image-cont img-fluid img-thumbnail">
            </div>
            <div class="col-md-4">
                <img src="b9.jpg" alt="realisation"  class="image-cont img-fluid img-thumbnail">
            </div>
        </div>
    </main>
    <div class="container text-center">
     <h1 style="font-family: algerian; color: rgb(83, 55, 13);">Voici quelques conceptions
         de notre architecte d'interieure </h1>
    </div>
    <div id="characterCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
          
          <div class="carousel-item active">
            <img src="c1.jpg" alt="realisation" style="display: block;margin-left: auto; margin-right: auto;"
             class="slide-cont">
            <div class="carousel-caption d-none d-md-block"></div>
          </div>
    
         
          <div class="carousel-item">
            <img src="c2.jpg" alt="realisation" style="display: block; margin-left: auto; margin-right: auto;"
            class="slide-cont">
            <div class="carousel-caption d-none d-md-block"></div>
          </div>
    
        
          <div class="carousel-item">
            <img src="c3.jpg" alt="realisation" style="display: block; margin-left: auto;margin-right: auto;"
            class="slide-cont">
            <div class="carousel-caption d-none d-md-block"></div>
          </div>
    
         
          <div class="carousel-item">
            <img src="c4.jpg" alt="realisation" style="display: block;margin-left: auto; margin-right: auto;"
            class="slide-cont">
            <div class="carousel-caption d-none d-md-block"></div>
          </div>
          <div class="carousel-item">
            <img src="c5.jpg" alt="Argus Rusard" style="display: block;margin-left: auto; margin-right: auto;"
            class="slide-cont">
            <div class="carousel-caption d-none d-md-block"></div>
          </div>
          <div class="carousel-item">
            <img src="c6.jpg" alt="Argus Rusard" style="display: block;margin-left: auto; margin-right: auto;"
            class="slide-cont">
            <div class="carousel-caption d-none d-md-block"></div>
          </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#characterCarousel" data-bs-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#characterCarousel" data-bs-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Next</span>
        </button>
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