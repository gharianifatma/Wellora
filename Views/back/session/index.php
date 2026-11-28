
<?php

function escapeSessionValue($value): string
{
    return htmlspecialchars(
        (string)($value ?? '—'),
        ENT_QUOTES,
        'UTF-8'
    );
}

?>

<div class="container-fluid">

    <div class="dashboard-header mb-4">
        <h1 class="dashboard-title">Gestion des sessions</h1>

        <p class="dashboard-subtitle">
            Consultation et suivi des sessions de connexion.
        </p>
    </div>

    <div class="card">
        <div class="card-body">

            <h5 class="card-title mb-3">
                Historique des sessions
            </h5>

            <?php if (empty($sessions)): ?>

                <div class="alert alert-info">
                    Aucune session trouvée.
                </div>

            <?php else: ?>

                <div class="table-responsive">

                    <table class="table table-striped table-hover">

                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Email</th>
                                <th>Date début</th>
                                <th>Date fin</th>
                                <th>Statut</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($sessions as $session): ?>

                                <tr>

                                    <td>
                                        <?= (int)$session['id'] ?>
                                    </td>

                                    <td>
                                        <?= escapeSessionValue($session['email']) ?>
                                    </td>

                                    <td>
                                        <?= escapeSessionValue($session['created_at']) ?>
                                    </td>

                                    <td>
                                        <?= escapeSessionValue($session['ended_at']) ?>
                                    </td>

                                    <td>

                                        <?php if ($session['status'] === 'active'): ?>

                                            <span class="badge bg-success">
                                                Active
                                            </span>

                                        <?php elseif ($session['status'] === 'ended'): ?>

                                            <span class="badge bg-secondary">
                                                Ended
                                            </span>

                                        <?php elseif ($session['status'] === 'revoked'): ?>

                                            <span class="badge bg-danger">
                                                Revoked
                                            </span>

                                        <?php else: ?>

                                            <span class="badge bg-warning">
                                                <?= escapeSessionValue($session['status']) ?>
                                            </span>

                                        <?php endif; ?>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php endif; ?>

        </div>
    </div>

</div>
