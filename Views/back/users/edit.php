
<?php
function editEscape($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<div class="container py-5">

    <div class="mb-4">
        <a href="?route=users/index" class="text-decoration-none">
            <i class="fas fa-arrow-left me-2"></i> Retour aux utilisateurs
        </a>

        <h2 class="fw-bold mt-3">Modifier un utilisateur</h2>
        <p class="text-muted">Modifiez les informations de cet utilisateur.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

        <form method="POST" action="index.php?page=user-update&id=<?= (int) $user['id'] ?>">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nom *</label>
                        <input type="text" name="nom"
                               class="form-control"
                               value="<?= editEscape($user['nom']) ?>"
                               maxlength="100" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Prénom *</label>
                        <input type="text" name="prenom"
                               class="form-control"
                               value="<?= editEscape($user['prenom']) ?>"
                               maxlength="100" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email *</label>
                        <input type="email" name="email"
                               class="form-control"
                               value="<?= editEscape($user['email']) ?>"
                               maxlength="150" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Téléphone</label>
                        <input type="tel" name="telephone"
                               class="form-control"
                               value="<?= editEscape($user['telephone'] ?? '') ?>"
                               maxlength="20">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nouveau mot de passe</label>
                        <input type="password" name="password"
                               class="form-control"
                               placeholder="Laisser vide pour conserver l'ancien"
                               minlength="8">
                        <small class="text-muted">
                            Facultatif : remplissez uniquement pour changer le mot de passe.
                        </small>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Rôle *</label>
                        <select name="role" class="form-select" required>
                            <option value="student"
                                <?= $user['role'] === 'student' ? 'selected' : '' ?>>
                                Étudiant
                            </option>

                            <option value="counselor"
                                <?= $user['role'] === 'counselor' ? 'selected' : '' ?>>
                                Conseiller
                            </option>

                            <option value="admin"
                                <?= $user['role'] === 'admin' ? 'selected' : '' ?>>
                                Administrateur
                            </option>
                        </select>
                    </div>

                </div>

                <hr>

                <div class="d-flex justify-content-end gap-2">
                    <a href="?route=users/index" class="btn btn-light">
                        Annuler
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>
                        Enregistrer les modifications
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
