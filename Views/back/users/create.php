
<div class="container py-5">

<div class="mb-4">
    <a href="?route=users/index" class="text-decoration-none">
        <i class="fas fa-arrow-left me-2"></i> Retour aux utilisateurs
    </a>
    <h2 class="fw-bold mt-3">Ajouter un utilisateur</h2>
    <p class="text-muted">Remplissez les informations du nouvel utilisateur.</p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

    <form method="POST" action="index.php?page=user-store">

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nom *</label>
                    <input type="text" name="nom"
                           class="form-control"
                           placeholder="Entrez le nom"
                           maxlength="100" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Prénom *</label>
                    <input type="text" name="prenom"
                           class="form-control"
                           placeholder="Entrez le prénom"
                           maxlength="100" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Adresse email *</label>
                    <input type="email" name="email"
                           class="form-control"
                           placeholder="exemple@email.com"
                           maxlength="150" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Téléphone</label>
                    <input type="tel" name="telephone"
                           class="form-control"
                           placeholder="Ex : +216 12 345 678"
                           maxlength="20">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Mot de passe *</label>
                    <input type="password" name="password"
                           class="form-control"
                           placeholder="Entrez un mot de passe"
                           minlength="8" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Rôle *</label>
                    <select name="role" class="form-select" required>
                        <option value="student">Étudiant</option>
                        <option value="counselor">Conseiller</option>
                        <option value="admin">Administrateur</option>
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
                    Enregistrer l'utilisateur
                </button>
            </div>

        </form>
    </div>
</div>
</div>
