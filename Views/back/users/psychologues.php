
<div class="container-fluid">

    <div class="dashboard-header mb-4">
        <h1 class="dashboard-title">Liste des psychologues</h1>
        <p class="dashboard-subtitle">
            Consulter les informations des psychologues inscrits sur Wellora.
        </p>
    </div>

    <div class="card">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Prénom</th>
                            <th>Email</th>
                            <th>Téléphone</th>
                            <th>Spécialité</th>
                            <th>N° professionnel</th>
                            <th>Statut</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($psychologues)): ?>

                            <?php foreach ($psychologues as $psy): ?>

                                <tr>
                                    <td><?= htmlspecialchars((string)$psy['id']) ?></td>

                                    <td><?= htmlspecialchars($psy['nom']) ?></td>

                                    <td><?= htmlspecialchars($psy['prenom']) ?></td>

                                    <td><?= htmlspecialchars($psy['email']) ?></td>

                                    <td><?= htmlspecialchars($psy['telephone'] ?? '') ?></td>

                                    <td><?= htmlspecialchars($psy['specialite']) ?></td>

                                    <td><?= htmlspecialchars($psy['numero_professionnel']) ?></td>

                                    <td>
                                        <?php if ($psy['status'] === 'active'): ?>
                                            <span class="badge bg-success">Actif</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Bloqué</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="8" class="text-center">
                                    Aucun psychologue trouvé.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>
