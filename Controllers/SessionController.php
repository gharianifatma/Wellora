
<?php

require_once __DIR__ . '/../Models/UserRepository.php';

class SessionController
{
    private UserRepository $repository;

    public function __construct()
    {
        $this->repository = new UserRepository();
    }

    // Vérifier que l'utilisateur est administrateur
    private function checkAdmin(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['user'])) {
            header('Location: index.php?page=login');
            exit;
        }

        if (($_SESSION['user']['role'] ?? '') !== 'admin') {
            http_response_code(403);
            exit('Accès réservé aux administrateurs.');
        }
    }

    // Afficher la gestion des sessions
    public function index(): void
    {
        $this->checkAdmin();

        // Récupérer les vraies sessions
        $sessions = $this->repository->getAllSessions();

        $role = 'admin';
        $title = 'Gestion des sessions';
        $currentPage = 'sessions';

        ob_start();

        require __DIR__ . '/../Views/back/sessions/index.php';

        $content = ob_get_clean();

        require __DIR__ . '/../Views/back/psy/layout.php';
    }
}
