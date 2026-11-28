
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$role = $_SESSION['user']['role'] ?? ($role ?? 'guest');
$currentPage = $_GET['page'] ?? 'admin';

$menus = [
    'admin' => [

        [
            'label' => 'Dashboard',
            'url' => 'index.php?page=admin',
            'page' => 'admin',
            'icon' => 'fa fa-dashboard'
        ],

        [
            'label' => 'Gestion des utilisateurs',
            'url' => 'index.php?page=users',
            'page' => 'users',
            'icon' => 'fa fa-users'
        ],

        [
            'label' => 'Gestion des sessions',
            'url' => 'index.php?page=sessions',
            'page' => 'sessions',
            'icon' => 'fa fa-shield'
        ],

        [
            'label' => 'Gestion des psychologues',
            'url' => 'index.php?page=psychologues',
            'page' => 'psychologues',
            'icon' => 'fa fa-user-md'
        ],

        [
            'label' => 'Gestion des rendez-vous',
            'url' => 'index.php?page=admin-all-appointments',
            'page' => 'admin-all-appointments',
            'icon' => 'fa fa-calendar'
        ],

        [
            'label' => 'Gestion des horaires',
            'url' => 'index.php?page=manage-schedules',
            'page' => 'manage-schedules',
            'icon' => 'fa fa-clock'
        ],

        [
            'label' => 'Paramètres',
            'url' => 'index.php?page=settings',
            'page' => 'settings',
            'icon' => 'fa fa-cog'
        ]

    ]
];

$menuItems = $menus[$role] ?? [];

?>

<aside class="sidebar">

    <div class="sidebar-header">
        <h3>Wellora</h3>
    </div>

    <nav class="sidebar-menu">
        <ul>

            <?php foreach ($menuItems as $item): ?>

                <li class="<?= $currentPage === $item['page'] ? 'active' : '' ?>">

                    <a href="<?= htmlspecialchars($item['url'], ENT_QUOTES, 'UTF-8') ?>">

                        <i class="<?= htmlspecialchars($item['icon'], ENT_QUOTES, 'UTF-8') ?>"></i>

                        <span>
                            <?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?>
                        </span>

                    </a>

                </li>

            <?php endforeach; ?>

        </ul>
    </nav>

</aside>
