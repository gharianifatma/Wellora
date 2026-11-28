
<?php
function showEscape($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<div class="container py-5">

    <div class="mb-4">
        <a href="?route=users/index" class="text-decoration-none">
            <i class="fas fa-arrow-left me-2"></i> Retour aux utilisateurs
        </a>

        <h2 class="fw-bold mt-3">Détails de l'utilisateur</h2>
        <p class="text-muted">Informations personnelles et rôle.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <div class="text-center mb-4">
                <div class="rounded-circle bg-primary bg-opacity-10
                            d-inline-flex align-items-center justify-content-center"
                     style="width:90px;height:90px;">
                    <i class="fas fa-user fa-3x text-primary"></i>
                </div>

                <h3 class="mt-3 fw-bold">
                    <?= showEscape($user['prenom']) ?>
                    <?= showEscape($user['nom']) ?>
                </h3>

                <span class="badge bg-primary">
                    <?= showEscape($user['role']) ?>
                </span>
            </div>

            <hr>

            <div class="row g-4">

                <div class="col-md-6">
                    <small class="text-muted">Identifiant</small>
                    <h6><?= (int)$user['id'] ?></h6>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Nom</small>
                    <h6><?= showEscape($user['nom']) ?></h6>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Prénom</small>
                    <h6><?= showEscape($user['prenom']) ?></h6>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Email</small>
                    <h6><?= showEscape($user['email']) ?></h6>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Téléphone</small>
                    <h6><?= showEscape($user['telephone'] ?? 'Non renseigné') ?></h6>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Rôle</small>
                    <h6><?= showEscape($user['role']) ?></h6>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Date de création</small>
                    <h6><?= showEscape($user['created_at'] ?? 'Non disponible') ?></h6>
                </div>

            </div>

            <hr>

            <div class="d-flex justify-content-end gap-2">
            <a href="index.php?page=users" class="btn btn-secondary">
    Retour aux utilisateurs
</a>

<a href="index.php?page=user-edit&id=<?= (int) $user['id'] ?>" class="btn btn-warning">
    Modifier
</a>
            </div>

        </div>
    </div>
</div>
