<?php

use App\Tools\NavigationTools;
use App\Entity\User;

$mainMenu = require_once __DIR__ . '/../App/Config/menu.php';
?>

<!DOCTYPE html>
<!-- lang="fr" : les lecteurs d'écran lisent la page avec une prononciation française -->
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <!-- Indispensable au responsive : la page prend la largeur réelle de l'écran du téléphone -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vite&Gourmand</title>
    <!-- 1. Bootstrap, puis 2. les icônes, 3. les polices de la charte, 4. ma feuille de style en dernier pour remplacer les couleurs de Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/public/assets/css/override-bootstrap.css?v=3">
</head>

<!-- data-theme="gourmand" active les variables de couleurs de la charte (override-bootstrap.css) -->
<body data-theme="gourmand">
    <div class="container">
        <!-- header : en-tête commun à toutes les pages.
            Mobile first : sur téléphone, chaque bloc prend toute la largeur (col-12) et est centré ;
            à partir des grands écrans (lg), les blocs se placent sur une ligne (col-lg-auto, justify-content-lg-between) -->
        <header class="d-flex flex-wrap align-items-center justify-content-center justify-content-lg-between py-3 mb-4 border-bottom border-dark border-2">
            <div class="col-12 col-lg-auto mb-2 mb-lg-0 text-center">
                <a href="/" class="d-inline-flex link-body-emphasis text-decoration-none">
                    <img src="/public/assets/images/logo_fond_or.svg" width="120" height="80" alt="Logo Vite & Gourmand">
                </a>
            </div>
            <!-- nav : les lecteurs d'écran annoncent « navigation, Menu principal » et permettent d'y aller directement -->
            <nav class="col-12 col-lg-auto mb-2 mb-lg-0" aria-label="Menu principal">
                <ul class="nav justify-content-center">
                    <?php foreach ($mainMenu as $item) {  ?>
                        <li><a href="/index.php?controller=<?= $item['controller'] ?>&action=<?= $item['action'] ?>" class="nav-link px-2 <?= NavigationTools::addActiveClass($item['controller'], $item['action']) ?>"><?= $item['label'] ?></a></li>
                    <?php } ?>
                </ul>
            </nav>
            <!-- Boutons du compte : ils changent selon que l'on est connecté ou non, et selon le rôle -->
            <div class="col-12 col-lg-auto d-flex flex-wrap gap-2 justify-content-center align-items-center">
                <?php if (User::isLogged()) { ?>
                    <span class="col-12 col-lg-auto text-center">Bonjour <?= htmlspecialchars(ucfirst($_SESSION['user']['prenom'])) ?></span>
                    <?php if (User::isEmploye() || User::isAdmin()) { ?>
                        <?php if (User::isAdmin()) { ?>
                            <a href="/index.php?controller=admin&action=employes" class="btn btn-sm btn-outline-primary">Administration</a>
                        <?php } ?>
                        <a href="/index.php?controller=employe&action=commandes" class="btn btn-sm btn-outline-primary">Espace employé</a>
                    <?php } ?>
                    <a href="/index.php?controller=compte&action=commandes" class="btn btn-sm btn-outline-primary">Mon espace</a>
                    <a href="/index.php?controller=auth&action=logout" class="btn btn-sm btn-outline-primary">Déconnexion</a>
                <?php } else { ?>
                    <a href="/index.php?controller=auth&action=login" class="btn btn-outline-primary">Connexion</a>
                    <a href="/index.php?controller=user&action=register" class="btn btn-primary">Inscription</a>
                <?php } ?>
            </div>
        </header>
    </div>
    <!-- main : le contenu propre à chaque page, entre l'en-tête et le pied de page (fermé dans footer.php) -->
    <main>
