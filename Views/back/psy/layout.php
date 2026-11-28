
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$user = $_SESSION['user'] ?? [];

$userInfo = [
    'id' => (int)($user['id'] ?? 0),

    'name' => trim(
        ($user['prenom'] ?? '') . ' ' . ($user['nom'] ?? '')
    ),

    'type' => [
        'admin' => 'admin',
        'student' => 'patient',
        'counselor' => 'doctor'
    ][$user['role'] ?? ''] ?? 'guest'
];

$role = $role ?? ($user['role'] ?? 'guest');

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <?php require_once __DIR__ . '/partials/head.php'; ?>

    <script src="Views/back/psy/assets/js/app.js"></script>
</head>

<body>

    <?php if (in_array($role, ['admin', 'psychologue', 'patient'], true)): ?>

        <?php require_once __DIR__ . '/partials/sidebar.php'; ?>

        <?php require_once __DIR__ . '/partials/header.php'; ?>

    <?php endif; ?>

    <main>

        <?= $content ?? '' ?>

    </main>

    <?php require_once __DIR__ . '/partials/footer.php'; ?>

    <?php require_once __DIR__ . '/partials/scripts.php'; ?>

    <script>
        if (typeof utils !== 'undefined') {

            utils.loadData();

            utils.setCurrentUser(
                <?= json_encode(
                    $userInfo,
                    JSON_HEX_TAG |
                    JSON_HEX_AMP |
                    JSON_HEX_APOS |
                    JSON_HEX_QUOT
                ) ?>
            );

        }
    </script>

</body>
</html>
