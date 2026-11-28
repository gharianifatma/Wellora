
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$error = $_SESSION['reset_password_error'] ?? '';

unset($_SESSION['reset_password_error']);

$token = $_GET['token'] ?? '';

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Réinitialiser le mot de passe - Wellora</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container d-flex justify-content-center align-items-center min-vh-100">

        <div class="card shadow p-4" style="max-width: 450px; width: 100%;">

            <div class="text-center mb-4">

                <h2 class="fw-bold">Nouveau mot de passe</h2>

                <p class="text-muted">
                    Choisissez un nouveau mot de passe pour votre compte.
                </p>

            </div>

            <?php if ($error !== ''): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form action="index.php?page=reset-password-submit" method="POST">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= htmlspecialchars(AuthController::token(), ENT_QUOTES, 'UTF-8') ?>"
                >

                <input
                    type="hidden"
                    name="token"
                    value="<?= htmlspecialchars($token, ENT_QUOTES, 'UTF-8') ?>"
                >

                <div class="mb-3">

                    <label for="password" class="form-label">
                        Nouveau mot de passe
                    </label>

                    <input
                        type="password"
                        class="form-control"
                        id="password"
                        name="password"
                        minlength="8"
                        placeholder="Minimum 8 caractères"
                        required
                    >

                </div>

                <div class="mb-3">

                    <label for="confirm_password" class="form-label">
                        Confirmer le mot de passe
                    </label>

                    <input
                        type="password"
                        class="form-control"
                        id="confirm_password"
                        name="confirm_password"
                        minlength="8"
                        placeholder="Confirmer votre mot de passe"
                        required
                    >

                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Réinitialiser le mot de passe
                </button>

            </form>

        </div>

    </div>

</body>
</html>
