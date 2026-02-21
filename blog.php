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
        .card-img-top {
           width: 100%; 
         height: 250px; 
         object-fit: cover; 
        }
    
        .video-container {
            max-width: 560px;  
            margin: auto;      
        }

        iframe {
            width: 100%;       
            height: 315px;     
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
    <div class="container text-center">
        <h2 style="color: rgb(48, 30, 3);"><b>Découvrez avec nous nos inspirations et quelques astuces de Déco</b></h2>
        <button type="button" class="btn btn-primary"><a href="#ast" style="color: white;text-decoration: none;">Inspirations</a></button>
        <button type="button" class="btn btn-secondary"><a href="#ast" style="color: white;text-decoration: none;">Astuces Déco</a></button>
        <button type="button" class="btn btn-success"><a href="#color" style="color: white;text-decoration: none;">Couleurs</a></button>
    </div>
    <main class="container mt-4">
            <div class="container text-center">
             <h2 style="color: rgb(117, 78, 19);"><b>Quelques inspirations</b></h2></div>
            <div class="row">
                <div class="col-md-4">
                    <div class="card">
                        <img src="goth.jpg" class="card-img-top" alt="gothique">
                        <div class="card-body">
                          <h5 class="card-title">Style gothique</h5>
                          <p class="card-text">
                            Le style gothique est un style architectural et artistique qui a émergé en Europe 
                            au 12e siècle et a dominé jusqu'au 16e siècle. Il est surtout associé à l'architecture
                             des cathédrales et des églises, mais il a également influencé les arts visuels,
                              la sculpture, et l'architecture civile.</p>
                          <a href="https://fr.pinterest.com/search/pins/?rs=ac&len=2&q=gothique%20interior%20des
                          ign&eq=gothique%20design&etslf=11926" class="btn btn-primary">En savoir plus</a>
                        </div>
                      </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <img src="pink.jpg" class="card-img-top" alt="pink">
                        <div class="card-body">
                          <h5 class="card-title">Cuisinette</h5>
                          <p class="card-text">
                            Une kitchenette rose peut être une petite cuisine fonctionnelle et charmante,
                             décorée dans des tons de rose. Ce style est souvent utilisé dans des espaces compacts
                              ou comme une partie d'un appartement, d'un studio ou même dans un espace dédié aux 
                              invités.</p>
                          <a href="hhttps://fr.pinterest.com/search/pins/?q=cuisinette&rs=typed" 
                          class="btn btn-primary">En savoir plus</a>
                        </div>
                      </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <img src="history.jpg" class="card-img-top" alt="antique">
                        <div class="card-body">
                          <h5 class="card-title">Antique</h5>
                          <p class="card-text">
                            Le design antique est un style qui s'inspire de l'architecture et des arts décoratifs
                             du passé, notamment de l'Antiquité grecque, romaine, égyptienne, 
                             et parfois du Moyen Âge. Ce style évoque la majesté et la richesse des civilisations
                              anciennes, en combinant des matériaux durables et des motifs classiques.</p>
                          <a href="https://fr.pinterest.com/search/pins/?rs=ac&len=2&q=vintage%20design
                          %20interior&eq=vintage%20design%20in&etslf=9364" class="btn btn-primary">En savoir plus</a>
                        </div>
                      </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="card">
                        <img src="luxury.jpg" class="card-img-top" alt="luxury">
                        <div class="card-body">
                          <h5 class="card-title">luxe</h5>
                          <p class="card-text">
                            Le design luxe se caractérise par l’utilisation de matériaux haut de gamme, 
                            une attention aux détails et une ambiance sophistiquée qui évoque la richesse, 
                            le confort et l'élégance. Un intérieur de luxe n’est pas seulement une question de prix,
                             mais aussi de goût et de finition.</p>
                          <a href="https://fr.pinterest.com/search/pins/?q=luxury%20design%20interior&rs=typed" 
                          class="btn btn-primary">En savoir plus</a>
                        </div>
                      </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <img src="bard.jpg" class="card-img-top" alt="bardage bois">
                        <div class="card-body">
                          <h5 class="card-title">Bardage interieur en bois</h5>
                          <p class="card-text">
                            Le bardage intérieur en bois est une technique de finition utilisée dans les espaces
                             intérieurs pour recouvrir les murs avec des panneaux de bois, créant ainsi un aspect 
                             naturel, chaleureux et élégant. Ce type de revêtement offre non seulement un excellent
                              isolant thermique et acoustique, mais il ajoute également une touche de raffinement à
                               n'importe quelle pièce.</p>
                          <a href="https://fr.pinterest.com/search/pins/?rs=ac&len=2&q=bardage%20bois%20int
                          %C3%A9rieur&eq=bardage%20bois%20in&etslf=12957" class="btn btn-primary">En savoir plus</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                       <img src="slow.jpg" class="card-img-top" alt="slow design">
                       <div class="card-body">
                         <h5 class="card-title">Slow design</h5>
                         <p class="card-text">
                          C'est un concept qui s'inspire du mouvement slow life et de la philosophie du slow food,
                           mettant l'accent sur des créations réfléchies, durables et respectueuses de 
                           l'environnement, tout en privilégiant la qualité sur la quantité. Ce mouvement vise à 
                           contrer la consommation rapide et excessive de biens en favorisant des processus
                            de design plus lents et plus conscients..</p>
                         <a href="https://fr.pinterest.com/search/pins/?rs=ac&len=2&q=slow%20design%20interior
                         &eq=slow%20design%20int%C3%A9&etslf=10142" class="btn btn-primary">En savoir plus</a>
                       </div>
                    </div>
                </div>
            </div>
    </main>
    <main class="container mt-4">
     <section id="ast">
        <div class="container text-center">
            <h2 style="color: rgb(117, 78, 19);"><b>Quelques astuces de Déco</b></h2>
            <div class="row">
                <div class="col-md-4">
                  <iframe 
                  class="info-video" 
                  width="320" 
                  height="240" 
                  src="https://www.youtube.com/embed/aSyGEtfURVA" 
                  title="YouTube video player" 
                  frameborder="0" 
                   allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                  allowfullscreen>
                  </iframe>
                </div>
                <div class="col-md-4">
                  <iframe 
                   class="info-video" 
                   width="320" 
                   height="240" 
                   src="https://www.youtube.com/embed/CQ_zG8qzR2I" 
                   title="YouTube video player" 
                  frameborder="0" 
                  allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                  allowfullscreen>         
                  </iframe>
                </div>
                <div class="col-md-4">
                    <iframe 
                     class="info-video" 
                     width="320" 
                     height="240" 
                     src="https://www.youtube.com/embed/pFnxcJpwanY" 
                     title="YouTube video player" 
                    frameborder="0" 
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                    allowfullscreen>         
                    </iframe>
                  </div>
            </div>
        </div>     
     </section>
    </main>
    <main class="container mt-2">
        <section id="color">
            <div class="container text-center">
             <h2 style="color: rgb(117, 78, 19);"><b>Palette de couleurs</b></h2></div>
             <P><b><i>Ceci n'est qu'un petit echantillon de palettes de couleurs qu'on possede;
                pour plus de choix vous n'avez qu'a venir au bureau ECO-DESIGN 😊</i></b></P>
            <div class="row">
                <div class="col-md-2">
                    <div class="color-schemes">
                        <div style="background-color: #4F0002; width: 100px; height: 100px;"></div> 
                        <div style="background-color:#720019; width: 100px; height: 100px;"></div> 
                        <div style="background-color:#CF4146; width: 100px; height: 100px;"></div> 
                        <div style="background-color:#FF8051; width: 100px; height: 100px;"></div> 
                        <div style="background-color:#FF9C54; width: 100px; height: 100px;"></div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="color-schemes">
                        <div style="background-color:#FFB116; width: 100px; height: 100px;"></div> 
                        <div style="background-color:#FC9100; width: 100px; height: 100px;"></div> 
                        <div style="background-color:#003051; width: 100px; height: 100px;"></div> 
                        <div style="background-color:#004792; width: 100px; height: 100px;"></div> 
                        <div style="background-color:#3F7CAF; width: 100px; height: 100px;"></div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="color-schemes">
                        <div style="background-color:#FEAC82; width: 100px; height: 100px;"></div> 
                        <div style="background-color:#FE938C; width: 100px; height: 100px;"></div> 
                        <div style="background-color:#FEC3A6; width: 100px; height: 100px;"></div> 
                        <div style="background-color:#EFE9AE; width: 100px; height: 100px;"></div> 
                        <div style="background-color:#CDEAC0; width: 100px; height: 100px;"></div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="color-schemes">
                        <div style="background-color:#595224; width: 100px; height: 100px;"></div> 
                        <div style="background-color:#EEC377; width: 100px; height: 100px;"></div> 
                        <div style="background-color:#F2A961; width: 100px; height: 100px;"></div> 
                        <div style="background-color:#F48950; width: 100px; height: 100px;"></div> 
                        <div style="background-color:#79301B; width: 100px; height: 100px;"></div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="color-schemes">
                        <div style="background-color:#711D1B; width: 100px; height: 100px;"></div> 
                        <div style="background-color:#BC9558; width: 100px; height: 100px;"></div> 
                        <div style="background-color:#442818; width: 100px; height: 100px;"></div> 
                        <div style="background-color:#9B592A; width: 100px; height: 100px;"></div> 
                        <div style="background-color:#FFE7AB; width: 100px; height: 100px;"></div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="color-schemes">
                        <div style="background-color:#FFA29A; width: 100px; height: 100px;"></div> 
                        <div style="background-color:#FAF2D9; width: 100px; height: 100px;"></div> 
                        <div style="background-color:#B4F2E5; width: 100px; height: 100px;"></div> 
                        <div style="background-color:#ABD8DF; width: 100px; height: 100px;"></div> 
                        <div style="background-color:#5D6371; width: 100px; height: 100px;"></div>
                    </div>
                </div>
            </div>
        </section>
    </main>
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
    