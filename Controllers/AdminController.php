
<?php

require_once __DIR__ . '/../Models/UserRepository.php';

class AdminController
{
    private UserRepository $userRepository;

    public function __construct()
    {
        $this->userRepository = new UserRepository();
    }

    private function render(
        string $view,
        string $title,
        string $currentPage,
        array $data = []
    ): void
    {
        $role = 'admin';

        ob_start();

        extract($data);

        require __DIR__ . '/../Views/back/psy/pages/admin/' . $view . '.php';

        $content = ob_get_clean();

        require __DIR__ . '/../Views/back/psy/layout.php';
    }

    public function index(): void
    {
        $this->render('dashboard', 'Dashboard Admin', 'admin');
    }

    public function manageDoctors(): void
    {
        $psychologues = $this->userRepository->getAllPsychologues();

        $this->render(
            'manage-doctors',
            'Manage Doctors',
            'manage-doctors',
            ['psychologues' => $psychologues]
        );
    }

    public function addDoctor(): void
    {
        $this->render('add-doctor', 'Add New Doctor', 'add-doctor');
    }

    public function allAppointments(): void
    {
        $this->render('admin-all-appointments', 'All Appointments', 'admin-all-appointments');
    }

    public function manageSchedules(): void
    {
        $this->render('manage-schedules', 'Manage Schedules', 'manage-schedules');
    }

    public function settings(): void
    {
        $this->render('settings', 'Settings', 'settings');
    }
}
