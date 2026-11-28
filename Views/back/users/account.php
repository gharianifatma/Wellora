
<div class="container" style="padding:2rem 1rem">
    <div class="card" style="padding:1.5rem;max-width:600px">

        <h1>Mon compte</h1>

        <?php if (isset($_SESSION['error'])): ?>
            <p role="alert" style="color:red">
                <?= htmlspecialchars($_SESSION['error'], ENT_QUOTES, 'UTF-8') ?>
            </p>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['success'])): ?>
            <p role="status" style="color:green">
                <?= htmlspecialchars($_SESSION['success'], ENT_QUOTES, 'UTF-8') ?>
            </p>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <h2>Informations personnelles</h2>

        <form method="post" action="index.php?page=update-profile">

            <input type="hidden" name="csrf_token"
                   value="<?= htmlspecialchars(AuthController::token(), ENT_QUOTES, 'UTF-8') ?>">

            <label for="nom">Nom</label>
            <input class="form-control" type="text" id="nom" name="nom"
                   value="<?= htmlspecialchars($user->getNom() ?? '', ENT_QUOTES, 'UTF-8') ?>" required>

            <label for="prenom">Prénom</label>
            <input class="form-control" type="text" id="prenom" name="prenom"
                   value="<?= htmlspecialchars($user->getPrenom() ?? '', ENT_QUOTES, 'UTF-8') ?>" required>

            <label for="email">Adresse e-mail</label>
            <input class="form-control" type="email" id="email" name="email"
                   value="<?= htmlspecialchars($user->getEmail() ?? '', ENT_QUOTES, 'UTF-8') ?>" required>

            <label for="telephone">Téléphone</label>
            <input class="form-control" type="tel" id="telephone" name="telephone"
                   value="<?= htmlspecialchars($user->getTelephone() ?? '', ENT_QUOTES, 'UTF-8') ?>">

            <hr>

            <h2>Modifier le mot de passe</h2>
            <p>Laissez ces champs vides si vous ne souhaitez pas changer votre mot de passe.</p>

            <label for="current_password">Mot de passe actuel</label>
            <input class="form-control" type="password" id="current_password"
                   name="current_password" autocomplete="current-password">

            <label for="new_password">Nouveau mot de passe</label>
            <input class="form-control" type="password" id="new_password"
                   name="new_password" minlength="8" autocomplete="new-password">

            <label for="confirm_password">Confirmer le nouveau mot de passe</label>
            <input class="form-control" type="password" id="confirm_password"
                   name="confirm_password" minlength="8" autocomplete="new-password">

            <button type="submit" class="btn btn-primary" style="margin-top:1rem">
                Enregistrer les modifications
            </button>
        </form>

        <hr>

        <h2>Supprimer mon compte</h2>

        <p>La suppression est définitive et supprime également les données liées par les relations de la base.</p>

        <form method="post" action="index.php?page=delete-own-account"
              onsubmit="return confirm('Supprimer définitivement votre compte ?')">

            <input type="hidden" name="csrf_token"
                   value="<?= htmlspecialchars(AuthController::token(), ENT_QUOTES, 'UTF-8') ?>">

            <label for="password">Confirmez votre mot de passe</label>
            <input class="form-control" type="password" id="password"
                   name="password" required autocomplete="current-password">

            <button type="submit" class="btn btn-danger">
                Supprimer mon compte
            </button>
        </form>

    </div>
</div>
