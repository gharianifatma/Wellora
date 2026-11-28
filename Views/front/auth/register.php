
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$error = $_SESSION['register_error'] ?? '';
unset($_SESSION['register_error']);

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Inscription - Wellora</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #eaf2ff, #f8faff);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
            padding: 30px 15px;
        }

        .register-card {
            width: 100%;
            max-width: 500px;
            background: white;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.08);
        }

        .brand {
            color: #066ac9;
            font-size: 30px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #777;
            text-align: center;
            margin-bottom: 30px;
        }

        .form-control,
        .form-select {
            padding: 12px;
            border-radius: 8px;
        }

        .btn-register {
            background: #066ac9;
            color: white;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            border: none;
        }

        .btn-register:hover {
            background: #0556a5;
            color: white;
        }

        .login-link {
            display: block;
            text-align: center;
            margin-top: 22px;
            color: #066ac9;
            text-decoration: none;
        }

        .section-title {
            color: #066ac9;
            font-weight: 600;
            margin-top: 25px;
            margin-bottom: 15px;
        }

        .professional-fields {
            display: none;
        }
    </style>

</head>

<body>

<div class="register-card">

    <div class="brand">WELLORA</div>

    <p class="subtitle">Créez votre compte</p>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="index.php?page=register-submit" id="registerForm">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars(AuthController::token(), ENT_QUOTES, 'UTF-8') ?>"
        >

        <h6 class="section-title">Type de compte</h6>

        <div class="mb-3">
            <label for="role" class="form-label">Je souhaite m'inscrire en tant que</label>

            <select class="form-select" id="role" name="role">
                <option value="student">Patient / Étudiant</option>
                <option value="counselor">Psychologue</option>
            </select>
        </div>

        <h6 class="section-title">Informations personnelles</h6>

        <div class="mb-3">
            <label for="nom" class="form-label">Nom</label>
            <input
                type="text"
                class="form-control"
                id="nom"
                name="nom"
                placeholder="Votre nom"
            >
        </div>

        <div class="mb-3">
            <label for="prenom" class="form-label">Prénom</label>
            <input
                type="text"
                class="form-control"
                id="prenom"
                name="prenom"
                placeholder="Votre prénom"
            >
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Adresse email</label>
            <input
                type="text"
                class="form-control"
                id="email"
                name="email"
                placeholder="exemple@email.com"
            >
        </div>

        <div class="mb-3">
            <label for="telephone" class="form-label">Téléphone</label>
            <input
                type="text"
                class="form-control"
                id="telephone"
                name="telephone"
                placeholder="Votre numéro de téléphone"
            >
        </div>

        <div class="professional-fields" id="professionalFields">

            <h6 class="section-title">Informations professionnelles</h6>

            <div class="mb-3">
                <label for="specialite" class="form-label">Spécialité</label>
                <input
                    type="text"
                    class="form-control"
                    id="specialite"
                    name="specialite"
                    placeholder="Exemple : Psychologie clinique"
                >
            </div>

            <div class="mb-3">
                <label for="numero_professionnel" class="form-label">
                    Numéro d'identification professionnelle
                </label>

                <input
                    type="text"
                    class="form-control"
                    id="numero_professionnel"
                    name="numero_professionnel"
                    placeholder="Votre numéro professionnel"
                >
            </div>

        </div>

        <h6 class="section-title">Sécurité du compte</h6>

        <div class="mb-3">
            <label for="password" class="form-label">Mot de passe</label>
            <input
                type="password"
                class="form-control"
                id="password"
                name="password"
                placeholder="Votre mot de passe"
            >
        </div>

        <div class="mb-4">
            <label for="confirm_password" class="form-label">
                Confirmer le mot de passe
            </label>

            <input
                type="password"
                class="form-control"
                id="confirm_password"
                name="confirm_password"
                placeholder="Confirmez votre mot de passe"
            >
        </div>

        <button type="submit" class="btn btn-register w-100">
            Créer mon compte
        </button>

    </form>

    <a href="index.php?page=login" class="login-link">
        Vous avez déjà un compte ? Se connecter
    </a>

    <a href="index.php?page=home" class="login-link">
        ← Retour à l'accueil
    </a>

</div>

<script>
    const roleSelect = document.getElementById('role');
    const professionalFields = document.getElementById('professionalFields');

    function toggleProfessionalFields() {
        if (roleSelect.value === 'counselor') {
            professionalFields.style.display = 'block';
        } else {
            professionalFields.style.display = 'none';
        }
    }

    roleSelect.addEventListener('change', toggleProfessionalFields);

    toggleProfessionalFields();
</script>

</body>
</html>
