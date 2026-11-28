
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$error = $_SESSION['forgot_password_error'] ?? '';
$success = $_SESSION['forgot_password_success'] ?? '';

unset($_SESSION['forgot_password_error']);
unset($_SESSION['forgot_password_success']);

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Mot de passe oublié - Wellora</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container d-flex justify-content-center align-items-center min-vh-100">

        <div class="card shadow p-4" style="max-width: 450px; width: 100%;">

            <div class="text-center mb-4">

                <h2 class="fw-bold">Mot de passe oublié ?</h2>

                <p class="text-muted">
                    Entrez votre adresse email pour recevoir un lien de réinitialisation.
                </p>

            </div>

            <?php if ($error !== ''): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <?php if ($success !== ''): ?>
                <div class="alert alert-success">
                    <?= htmlspecialchars($success) ?>
                </div>
            <?php endif; ?>

            <form action="index.php?page=forgot-password-submit" method="POST">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= htmlspecialchars(AuthController::token(), ENT_QUOTES, 'UTF-8') ?>"
                >

                <div class="mb-3">

                    <label for="email" class="form-label">
                        Adresse email
                    </label>

                    <input
                        type="email"
                        class="form-control"
                        id="email"
                        name="email"
                        placeholder="exemple@gmail.com"
                    >

                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Envoyer le lien
                </button>

            </form>

            <div class="text-center mt-3">

                <a href="index.php?page=login" class="text-decoration-none">
                    Retour à la connexion
                </a>

            </div>

        </div>

    </div>

</body>
</html>
