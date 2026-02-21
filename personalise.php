<?php
require_once 'auth.php';
require_once 'connexion.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $woodType = $_POST['woodType'];
    $customText = $_POST['customText'] ?? '';
    $fontChoice = $_POST['fontChoice'];
    $motifChoice = $_POST['motifChoice'] ?? '';

    try {
        $connexion->beginTransaction();

        $stmt = $connexion->prepare("INSERT INTO personnalisations 
                                    (user_id, wood_type, custom_text, font_style, motif) 
                                    VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $_SESSION['user']['id'],
            $woodType,
            $customText,
            $fontChoice,
            $motifChoice
        ]);

        $titre = "Design personnalisé - " . date('d/m/Y H:i');
        $description = "Type de bois: $woodType\n";
        $description .= "Texte: " . (!empty($customText) ? $customText : "Aucun") . "\n";
        $description .= "Style de police: $fontChoice\n";
        $description .= "Motif: " . (!empty($motifChoice) ? basename($motifChoice, '.jpg') : "Aucun");

        $stmt = $connexion->prepare("INSERT INTO projets 
                                    (user_id, titre, description, email) 
                                    VALUES (?, ?, ?, ?)");
        $stmt->execute([
            $_SESSION['user']['id'],
            $titre,
            $description,
            $_SESSION['user']['email']
        ]);

        $connexion->commit();
        
        $_SESSION['success'] = "Votre design a été enregistré et ajouté à vos projets!";
        header('Location: projets.php');
        exit();
    } catch (PDOException $e) {
        $connexion->rollBack();
        $error = "Erreur lors de l'enregistrement: " . $e->getMessage();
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
    <div class="container text-center">
        <h2 style="color: rgb(48, 30, 3);"><b>Personnalisez votre propre design sur Bois</b></h2>
        <p>Ceci n'est qu'un petit échantillon de ce qu'on posséde</p>
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>
    
            <form method="POST" id="designForm">
                <div class="row">
                    <div class="col-md-3">
                        <h4>1. Choisissez le type de bois</h4>
                        <select class="form-select" id="woodType" name="woodType">
                        <option value="Bois rouge">Bois rouge</option>
                            <option value="Bois dur">Bois dur</option>
                            <option value="MDF">MDF</option>
                            <option value="Plexiglas">Plexiglas</option>
                            <option value="Alucobande">Alucobade</option>
                        </select>
                    </div>
    
                    <div class="col-md-6 text-center">
                        <h4>2. Aperçu du Design</h4>
                        <div class ="preview" style=" height: 300px;position: relative; border: 1 px solid black;">
                         <img src="" alt="Motif" id="motifPreview" style="display: none; max-width: 100%; 
                         height: auto;">
                         <span id="textPreview" style="position: absolute; top: 50%; left: 50%; 
                         transform: translate(-50%, -50%);">Votre texte ici</span>
                        </div>
                    </div>
                    
    
                    <div class="col-md-3 form-section">
                        <h4>3. Personnalisez</h4>
                        <div class="mb-3">
                            <label for="customText" class="form-label">Texte à graver</label>
                            <input type="text" class="form-control" id="customText" name="customText" placeholder="Entrez votre texte">
                        </div>
                        <div class="mb-3">
                            <label for="fontChoice" class="form-label">Style de police</label>
                            <select class="form-select" id="fontChoice" name="fontChoice">
                                <option value="Arial">Arial</option>
                                <option value="Times New Roman">Times New Roman</option>
                                <option value="Courier">Courier</option>
                                <option value="Verdana">Verdana</option>
                                <option value="cursive">cursive</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="motifChoice" class="form-label">Ajoutez un motif</label>
                            <select class="form-select" id="motifChoice" name="motifChoice">
                                <option value="">Aucun</option>
                                <option value="f.jpg">Motif Floral</option>
                                <option value="geo.jpg">Motif Géométrique</option>
                                <option value="ab.jpg">Motif Abstrait</option>
                            </select>
                        </div>
                       
                    </div>
                </div>
    
                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-success btn-lg" style="margin-top: -1%;">
                        Créer Mon Design
                    </button>
                </div>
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

    
        <script>
            document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('customText').addEventListener('input', function() {
        const textPreview = document.getElementById('textPreview');
        textPreview.innerText = this.value || "Votre texte ici";
    });
    
    document.getElementById('fontChoice').addEventListener('change', function() {
        const textPreview = document.getElementById('textPreview');
        textPreview.style.fontFamily = this.value;
    });

    document.getElementById('motifChoice').addEventListener('change', function() {
    const motifPreview = document.getElementById('motifPreview');
    if (this.value) {
        motifPreview.src = 'motifs/' + this.value;
        motifPreview.style.display = 'block';
        motifPreview.style.maxWidth = '100%';
        motifPreview.style.maxHeight = '100%';
        motifPreview.style.objectFit = 'contain';
    } else {
        motifPreview.style.display = 'none';
    }
});
    
    document.getElementById('designForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const woodType = document.getElementById('woodType').value;
        const customText = document.getElementById('customText').value;
        const fontChoice = document.getElementById('fontChoice').value;
        const motifChoice = document.getElementById('motifChoice').value;
        
        if (!woodType) {
            alert('Veuillez sélectionner un type de bois');
            return;
        }
        
        alert(`Votre design a été enregistré :
- Type de bois : ${woodType}
- Texte : ${customText || "Aucun"}
- Style de police : ${fontChoice}
- Motif : ${motifChoice ? motifChoice.replace('.jpg', '') : "Aucun"}`);
        
        setTimeout(() => {
            this.submit();
        }, 100);
    });
});
        </script>
          <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
          <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>
          <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
        
</body>
</html>
    
