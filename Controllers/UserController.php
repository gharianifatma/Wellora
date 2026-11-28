
<?php

require_once __DIR__ . '/AuthController.php';

class UserController
{
    private UserRepository $repository;

    public function __construct()
    {
        $this->repository = new UserRepository();
    }

    private function requireAdmin(): void
    {
        if (($_SESSION['user']['role'] ?? '') !== 'admin') {
            http_response_code(403);
            exit('Accès interdit');
        }
    }

    public function index(): void
    {
        $this->requireAdmin();

        $users = $this->repository->getAll();
        AuthController::token();

        $role = 'admin';
        $title = 'Gestion des utilisateurs';
        $currentPage = 'users';

        ob_start();
        require __DIR__ . '/../Views/back/users/index.php';
        $content = ob_get_clean();

        require __DIR__ . '/../Views/back/psy/layout.php';
    }

    private function target(): User
    {
        $this->requireAdmin();
        AuthController::requirePost();

        $id = filter_var(
            $_POST['id'] ?? null,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        if (!$id) {
            http_response_code(400);
            exit('ID invalide');
        }

        $user = $this->repository->getById($id);

        if (!$user || !in_array($user->getRole(), ['student', 'counselor'], true)) {
            http_response_code(403);
            exit('Compte protégé ou introuvable');
        }

        return $user;
    }

    public function banUser(): void
    {
        $this->changeStatus('blocked');
    }

    public function unbanUser(): void
    {
        $this->changeStatus('active');
    }

    private function changeStatus(string $status): void
    {
        $user = $this->target();
        $user->setStatus($status);

        $_SESSION['success'] = $this->repository->updateStatus($user)
            ? 'Statut modifié.'
            : 'Statut inchangé.';
    }

    public function deleteUser(): void
    {
        $user = $this->target();
        $this->remove($user->getId());
    }

    private function remove(int $id): bool
    {
        try {
            $ok = $this->repository->delete($id);
        } catch (PDOException $e) {
            if ($e->getCode() !== '23000') {
                throw $e;
            }

            $_SESSION['error'] = 'Suppression impossible : des données liées existent.';
            return false;
        }

        $_SESSION[$ok ? 'success' : 'error'] = $ok
            ? 'Compte supprimé.'
            : 'Compte non supprimé.';

        return $ok;
    }

    // Afficher la page Mon compte
    public function account(): void
    {
        $this->requireOwn();

        $user = $this->repository->getById((int) $_SESSION['user']['id']);

        if (!$user) {
            http_response_code(404);
            exit('Utilisateur introuvable.');
        }

        AuthController::token();

        // Conserver les rôles utilisés par le thème
        $role = $_SESSION['user']['role'] === 'student'
            ? 'patient'
            : 'psychologue';

        $title = 'Mon compte';
        $currentPage = 'account';

        ob_start();
        require __DIR__ . '/../Views/back/users/account.php';
        $content = ob_get_clean();

        require __DIR__ . '/../Views/back/psy/layout.php';
    }

    private function requireOwn(): void
    {
        if (!in_array(
            $_SESSION['user']['role'] ?? '',
            ['student', 'counselor'],
            true
        )) {
            http_response_code(403);
            exit('Accès interdit');
        }
    }

    // Modifier le profil et le mot de passe
    public function updateProfile(): void
    {
        $this->requireOwn();
        AuthController::requirePost();

        $user = $this->repository->getById((int) $_SESSION['user']['id']);

        if (!$user) {
            $_SESSION['error'] = 'Utilisateur introuvable.';
            return;
        }

        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $telephone = trim($_POST['telephone'] ?? '');

        // Validation des informations personnelles
        if ($nom === '' || $prenom === '' || $email === '') {
            $_SESSION['error'] = 'Veuillez remplir tous les champs obligatoires.';
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['error'] = 'Adresse e-mail invalide.';
            return;
        }

        if ($this->repository->emailExistsForAnotherUser($email, $user->getId())) {
            $_SESSION['error'] = 'Cette adresse e-mail est déjà utilisée.';
            return;
        }

        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        $changePassword = $currentPassword !== ''
            || $newPassword !== ''
            || $confirmPassword !== '';

        // Vérification du mot de passe si modification demandée
        if ($changePassword) {
            if (!is_string($currentPassword) ||
                !password_verify($currentPassword, $user->getPassword())) {
                $_SESSION['error'] = 'Mot de passe actuel incorrect.';
                return;
            }

            if (!is_string($newPassword) || strlen($newPassword) < 8) {
                $_SESSION['error'] = 'Le nouveau mot de passe doit contenir au moins 8 caractères.';
                return;
            }

            if (!is_string($confirmPassword) || $newPassword !== $confirmPassword) {
                $_SESSION['error'] = 'Les nouveaux mots de passe ne correspondent pas.';
                return;
            }
        }

        // Modifier les informations personnelles
        $user->setNom($nom);
        $user->setPrenom($prenom);
        $user->setEmail($email);
        $user->setTelephone($telephone !== '' ? $telephone : null);

        if (!$this->repository->updateProfile($user)) {
            $_SESSION['error'] = 'Erreur lors de la modification du profil.';
            return;
        }

        // Modifier le mot de passe si demandé
        if ($changePassword) {
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

            if (!$this->repository->updatePassword($user->getId(), $hashedPassword)) {
                $_SESSION['error'] = 'Erreur lors de la modification du mot de passe.';
                return;
            }
        }

        // Actualiser les informations de la session
        $_SESSION['user']['nom'] = $user->getNom();
        $_SESSION['user']['prenom'] = $user->getPrenom();
        $_SESSION['user']['email'] = $user->getEmail();

        $_SESSION['success'] = 'Votre profil a été modifié avec succès.';
    }

    // Supprimer son propre compte
    public function deleteOwnAccount(): bool
    {
        $this->requireOwn();
        AuthController::requirePost();

        $user = $this->repository->getById((int) $_SESSION['user']['id']);
        $password = $_POST['password'] ?? null;

        if (!$user || !is_string($password) ||
            !password_verify($password, $user->getPassword())) {
            $_SESSION['error'] = 'Mot de passe incorrect.';
            return false;
        }

        if (!$this->remove($user->getId())) {
            return false;
        }

        (new AuthController())->logout();

        return true;
    }
    public function psychologues(): void
{
    $this->requireAdmin();

    $psychologues = $this->repository->getAllPsychologues();

    $role = 'admin';
    $title = 'Liste des psychologues';
    $currentPage = 'psychologues';

    ob_start();
    require __DIR__ . '/../Views/back/users/psychologues.php';
    $content = ob_get_clean();

    require __DIR__ . '/../Views/back/psy/layout.php';
}
}
