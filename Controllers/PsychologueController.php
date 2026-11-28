
<?php

class PsychologueController
{
    private function render(
        string $view,
        string $title,
        string $currentPage
    ): void
    {
        $role = 'psychologue';

        ob_start();

        require __DIR__ . '/../Views/back/psy/pages/psychologue/' . $view . '.php';

        $content = ob_get_clean();

        require __DIR__ . '/../Views/back/psy/layout.php';
    }

    public function index(): void
    {
        $this->render('dashboard', 'Dashboard Psychologue', 'psychologue');
    }
}
