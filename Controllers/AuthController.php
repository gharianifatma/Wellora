
<?php

require_once __DIR__ . '/../Models/User.php';
require_once __DIR__ . '/../Models/UserRepository.php';
require_once __DIR__ . '/../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;

class AuthController
{
    // false = connexion normale avec enregistrement MySQL
    // true = mode démonstration
    public const DEMO_MODE = false;

    private User $user;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->user = new User();
    }

    // ==========================================
    // PROTECTION CSRF
    // ==========================================

    public static function token(): string
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    public static function requirePost(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            http_response_code(405);
            exit('Méthode non autorisée.');
        }

        $submittedToken = $_POST['csrf_token'] ?? null;
        $sessionToken = $_SESSION['csrf_token'] ?? null;

        if (
            !is_string($submittedToken) ||
            !is_string($sessionToken) ||
            !hash_equals($sessionToken, $submittedToken)
        ) {
            http_response_code(403);
            exit('Requête invalide.');
        }
    }

    // ==========================================
    // AUTHENTIFICATION
    // ==========================================

    public function authenticate(
        string $email,
        string $password
    ): bool {

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $email = trim($email);

        if ($email === '' || $password === '') {
            $_SESSION['login_error'] =
                'Veuillez remplir tous les champs.';

            return false;
        }

        try {
            $repository = new UserRepository();

            // Chercher l'utilisateur par email.
            $user = $repository->getByEmail($email);

            // Vérifier l'existence et le mot de passe.
            if (
                $user === null ||
                !password_verify($password, $user->getPassword())
            ) {
                $_SESSION['login_error'] =
                    'Email ou mot de passe incorrect.';

                return false;
            }

            // Vérifier le statut du compte.
            if ($user->getStatus() !== 'active') {
                $_SESSION['login_error'] =
                    'Votre compte n’est pas actif.';

                return false;
            }

            // Enregistrer l'utilisateur et sa session.
            $this->saveUser($user, false);

            unset($_SESSION['login_error']);

            return true;

        } catch (Throwable $e) {

            error_log(
                'Erreur authentification : ' . $e->getMessage()
            );

            $_SESSION['login_error'] =
                'Une erreur est survenue lors de la connexion.';

            return false;
        }
    }

    // ==========================================
    // ENREGISTREMENT DE LA SESSION
    // ==========================================

    private function saveUser(
        User $user,
        bool $demo = false
    ): void {

        $userId = $user->getId();

        // Vérifier si c'est un compte de démonstration.
        if ($demo || !$userId) {

            $_SESSION['user'] = [
                'id' => $userId,
                'nom' => $user->getNom(),
                'prenom' => $user->getPrenom(),
                'email' => $user->getEmail(),
                'role' => $user->getRole(),
                'status' => $user->getStatus(),
                'demo' => true
            ];

            unset($_SESSION['session_hash']);

            return;
        }

        $repository = new UserRepository();

        // Terminer l'ancienne session si nécessaire.
        if (!empty($_SESSION['session_hash'])) {
            $repository->endSession(
                $_SESSION['session_hash']
            );
        }

        // Renouveler l'identifiant PHP.
        session_regenerate_id(true);

        // Générer un hash sécurisé.
        $sessionHash = hash('sha256', session_id());

        // Créer la session dans la base de données.
        $created = $repository->createSession(
            (int) $userId,
            $sessionHash,
            $_SERVER['REMOTE_ADDR'] ?? null,
            $_SERVER['HTTP_USER_AGENT'] ?? null
        );

        if (!$created) {
            throw new RuntimeException(
                "Impossible d'enregistrer la session MySQL."
            );
        }

        // Sauvegarder les informations de session.
        $_SESSION['session_hash'] = $sessionHash;

        $_SESSION['user'] = [
            'id' => $userId,
            'nom' => $user->getNom(),
            'prenom' => $user->getPrenom(),
            'email' => $user->getEmail(),
            'role' => $user->getRole(),
            'status' => $user->getStatus(),
            'demo' => false
        ];
    }

    // ==========================================
    // VÉRIFICATION DE LA SESSION
    // ==========================================

    public function refresh(): void
    {
        if (empty($_SESSION['user'])) {
            return;
        }

        // Les comptes démo ne sont pas contrôlés en BDD.
        if (!empty($_SESSION['user']['demo'])) {
            return;
        }

        $userId = (int) ($_SESSION['user']['id'] ?? 0);

        $sessionHash = $_SESSION['session_hash'] ?? '';

        if ($userId <= 0 || $sessionHash === '') {

            unset(
                $_SESSION['user'],
                $_SESSION['session_hash']
            );

            session_regenerate_id(true);

            return;
        }

        try {
            $repository = new UserRepository();

            $isActive = $repository->isSessionActive(
                $userId,
                $sessionHash
            );

            if (!$isActive) {

                unset(
                    $_SESSION['user'],
                    $_SESSION['session_hash']
                );

                session_regenerate_id(true);

                $_SESSION['login_error'] =
                    'Votre session a été révoquée. Veuillez vous reconnecter.';
            }

        } catch (Throwable $e) {

            error_log(
                'Erreur vérification session : ' . $e->getMessage()
            );

            unset(
                $_SESSION['user'],
                $_SESSION['session_hash']
            );

            session_regenerate_id(true);
        }
    }

    // ==========================================
    // DÉCONNEXION
    // ==========================================

    public function logout(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Terminer la session dans MySQL.
        if (!empty($_SESSION['session_hash'])) {

            try {
                $repository = new UserRepository();

                $repository->endSession(
                    $_SESSION['session_hash']
                );

            } catch (Throwable $e) {

                error_log(
                    'Erreur fermeture session : ' . $e->getMessage()
                );
            }
        }

        // Supprimer les données de connexion.
        unset(
            $_SESSION['user'],
            $_SESSION['session_hash']
        );

        // Renouveler l'identifiant.
        session_regenerate_id(true);
    }
}
