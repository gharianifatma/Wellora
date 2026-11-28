
<nav class="navbar navbar-expand-lg wellora-navbar">
    <div class="container-fluid px-lg-5">

        <!-- Logo -->
        <a class="navbar-brand wellora-brand" href="index.php?page=home">
    <img src="Views/front/assets/images/wellora-logo.png" alt="Wellora, your wellness your way">
</a>

        <!-- Menu mobile -->
        <button class="navbar-toggler" type="button"
                data-toggle="collapse"
                data-target="#welloraNav"
                aria-controls="welloraNav"
                aria-expanded="false"
                aria-label="Ouvrir le menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navigation -->
        <div class="collapse navbar-collapse" id="welloraNav">

            <ul class="navbar-nav mx-auto">

                <li class="nav-item">
                    <a class="nav-link active" href="index.php?page=home">
                        Accueil
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="index.php?page=home#apropos">
                        À propos
                    </a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#"
                       id="featuresDropdown" role="button"
                       data-toggle="dropdown">
                        Fonctionnalités
                    </a>

                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="index.php?page=home#fonctionnalites">
                            Nos fonctionnalités
                        </a>
                        <a class="dropdown-item" href="index.php?page=home#evenements">
                            Campagnes et événements
                        </a>
                    </div>
                </li>

                <li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle" href="#"
       id="resourcesDropdown" role="button"
       data-toggle="dropdown">
        Ressources
    </a>

    <div class="dropdown-menu">
        <a class="dropdown-item" href="index.php?page=blog">Articles</a>
        <a class="dropdown-item" href="index.php?page=home#communaute">Communauté</a>
    </div>
</li>

                <li class="nav-item">
                    <a class="nav-link" href="index.php?page=home#faq">
                        FAQ
                    </a>
                </li>

            </ul>

            <!-- Boutons d'authentification -->
            <div class="wellora-auth-buttons">
<?php if (isset($_SESSION['user'])): ?>
<a class="btn-login" href="index.php?page=<?= ['admin'=>'admin','student'=>'patient','counselor'=>'psychologue'][$_SESSION['user']['role']] ?? 'home' ?>">Mon espace</a>
<a class="btn-login" href="index.php?page=logout">Déconnexion</a>
<?php else: ?>

                <a href="index.php?page=login"
                   class="btn-login">
                    Se connecter
                </a>

                <div class="dropdown register-dropdown">
                    <button class="btn-register dropdown-toggle"
                            type="button"
                            id="registerDropdown"
                            data-toggle="dropdown">
                        Créer un compte
                    </button>

                    <div class="dropdown-menu dropdown-menu-right">
                        <a class="dropdown-item"
                           href="index.php?page=register-student">
                            🎓 Compte étudiant
                        </a>

                        <a class="dropdown-item"
                           href="index.php?page=register-psychologist">
                            🧠 Compte psychologue
                        </a>
                    </div>
                </div>

<?php endif; ?>
            </div>
        </div>
    </div>
</nav>
