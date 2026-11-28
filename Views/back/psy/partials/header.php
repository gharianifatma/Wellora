
<?php

$role = $role ?? 'guest';

$headers = [
    'admin' => 'admin.php',
    'psychologue' => 'psychologue.php',
    'patient' => 'patient.php'
];

if (isset($headers[$role])) {
    $headerPath = __DIR__ . '/headers/' . $headers[$role];

    if (file_exists($headerPath)) {
        require $headerPath;
    }
}
