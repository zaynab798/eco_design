<?php
require_once 'auth.php';
require_once 'connexion.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        
        $required = ['firstName', 'lastName', 'email', 'projet'];
        foreach ($required as $field) {
            if (empty($_POST[$field])) {
                throw new Exception("Le champ $field est obligatoire");
            }
        }

        
        $titre = "Projet de " . $_POST['firstName'] . " " . $_POST['lastName'];
        $description = $_POST['projet'];
        $email = $_POST['email'];
        $phone = $_POST['phone'] ?? null;
        $callback = $_POST['callback'] ?? null;
        $how = $_POST['how'] ?? null;
        
        
        $stmt = $connexion->prepare("INSERT INTO projets 
                                    (user_id, titre, description, email, phone, callback, how) 
                                    VALUES (?, ?, ?, ?, ?, ?,?)");
        
        $stmt->execute([
            $_SESSION['user']['id'],
            $titre,
            $description,
            $email,
            $phone,
            $callback,
            $how
        ]);
        
        $_SESSION['success'] = "Votre demande de projet a été enregistrée avec succès !";
        header('Location: projets.php');
        exit();
        
    } catch (PDOException $e) {
        $error = "Erreur lors de l'enregistrement : " . $e->getMessage();
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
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
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success"><?= $_SESSION['success'] ?></div>
    <?php unset($_SESSION['success']); ?>
    <?php endif; ?>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6 form-section">
                <h2 style="color: rgb(98, 58, 10);">Une demande de projet?</h2>
                <p>
                    <b>Nous vous remercions de nous avoir choisi pour la création de votre projet.
                    Ceci est une promesse de toute l'équipe ECO-DESIGN: vous n'allez pas regretter de nous avoir
                    fait confiance!
                    Merci de bien vouloir remplir le formulaire ci-dessous</b>
                </p>
                
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>
                
                <form method="POST" id="projectform">
                    <div class="mb-3">
                        <label for="firstName" class="form-label">Prénom *</label>
                        <input type="text" class="form-control" id="firstName" name="firstName" 
                            value="<?= $_POST['firstName'] ?? '' ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="lastName" class="form-label">Nom *</label>
                        <input type="text" class="form-control" id="lastName" name="lastName" 
                            value="<?= $_POST['lastName'] ?? '' ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email *</label>
                        <input type="email" class="form-control" id="email" name="email" 
                            value="<?= $_POST['email'] ?? '' ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="phone" class="form-label">Numéro de téléphone</label>
                        <input type="tel" class="form-control" id="phone" name="phone" 
                            value="<?= $_POST['phone'] ?? '' ?>">
                    </div>
                    <div class="mb-3">
                        <label for="projet" class="form-label">Description de votre projet *</label>
                        <textarea class="form-control" id="projet" name="projet" rows="3" required><?= 
                            $_POST['projet'] ?? '' ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="callback" class="form-label">Quand souhaitez-vous être rappelé ?</label>
                        <input type="datetime-local" class="form-control" id="callback" name="callback" 
                            value="<?= $_POST['callback'] ?? '' ?>">
                    </div>
                    <div class="mb-3">
                        <label for="how" class="form-label">Comment nous avez-vous connus ?</label>
                        <input type="text" class="form-control" id="how" name="how" 
                            value="<?= $_POST['how'] ?? '' ?>" placeholder="Comment nous avez-vous connus ?">
                    </div>
                    <button type="submit" class="btn btn-primary">Envoyer</button>
                </form>
            </div>
        <div class="col-md-6">
            <img src="E1.JPG" alt="Image de projet" class="img-fluid">
        </div>
    </div>
</div>
    <script>
        document.getElementById('projectForm').addEventListener('submit', function(e) {
            const required = ['firstName', 'lastName', 'projet'];
            let isValid = true;
            
            required.forEach(field => {
                const element = document.getElementById(field);
                if (!element.value.trim()) {
                    element.classList.add('is-invalid');
                    isValid = false;
                } else {
                    element.classList.remove('is-invalid');
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                alert('Veuillez remplir tous les champs obligatoires');
            }
        });
    </script>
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