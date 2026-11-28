
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$error = $_SESSION['login_error'] ?? '';
$success = $_SESSION['register_success'] ?? '';
$loginSuccess = $_SESSION['login_success'] ?? '';

unset(
    $_SESSION['login_error'],
    $_SESSION['register_success'],
    $_SESSION['login_success']
);

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Connexion - Wellora</title>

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
        }

        .login-card {
            width: 100%;
            max-width: 430px;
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

        .form-control {
            padding: 12px;
            border-radius: 8px;
        }

        .btn-login {
            background: #066ac9;
            color: white;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            border: none;
        }

        .btn-login:hover {
            background: #0556a5;
            color: white;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 22px;
            color: #066ac9;
            text-decoration: none;
        }

        .forgot-link {
            display: block;
            text-align: right;
            margin-top: 10px;
            margin-bottom: 20px;
            color: #066ac9;
            text-decoration: none;
            font-size: 14px;
        }

        .forgot-link:hover,
        .back-link:hover {
            text-decoration: underline;
        }
    </style>

</head>

<body>

<div class="login-card">

    <div class="brand">WELLORA</div>

    <p class="subtitle">Connectez-vous à votre espace</p>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <div class="alert alert-success">
            <?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($loginSuccess)): ?>
        <div class="alert alert-success">
            <?= htmlspecialchars($loginSuccess, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="index.php?page=login-submit" id="loginForm">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars(AuthController::token(), ENT_QUOTES, 'UTF-8') ?>"
        >

        <div class="mb-3">
            <label for="email" class="form-label">Adresse email</label>

            <input
                type="email"
                class="form-control"
                id="email"
                name="email"
                placeholder="exemple@email.com"
                required
            >
        </div>

        <div class="mb-2">
            <label for="password" class="form-label">Mot de passe</label>

            <input
                type="password"
                class="form-control"
                id="password"
                name="password"
                placeholder="Votre mot de passe"
                required
            >
        </div>

        <a href="index.php?page=forgot-password" class="forgot-link">
            Mot de passe oublié ?
        </a>

        <button type="submit" class="btn btn-login w-100">
            Se connecter
        </button>

    </form>

    <a href="index.php?page=register" class="back-link">
        Vous n'avez pas encore de compte ? S'inscrire
    </a>

    <a href="index.php?page=home" class="back-link">
        ← Retour à l'accueil
    </a>

</div>

</body>
</html>
