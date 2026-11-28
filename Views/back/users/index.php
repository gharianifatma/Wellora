<div class="container" style="padding:2rem 1rem">
<h1>Gestion des utilisateurs</h1>
<p>Bloquer, débloquer ou supprimer les comptes étudiants et psychologues.</p>
<?php foreach (['success','error'] as $type): if (isset($_SESSION[$type])): ?>
<p role="status"><?= htmlspecialchars($_SESSION[$type], ENT_QUOTES, 'UTF-8') ?></p>
<?php unset($_SESSION[$type]); endif; endforeach; ?>
<div class="card" style="overflow-x:auto"><table class="table" style="width:100%">
<thead><tr><th>ID</th><th>Nom</th><th>Email</th><th>Rôle</th><th>Statut</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($users as $user): ?>
<tr><td><?= (int)$user['id'] ?></td><td><?= htmlspecialchars($user['prenom'].' '.$user['nom'], ENT_QUOTES, 'UTF-8') ?></td><td><?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?></td><td><?= htmlspecialchars($user['role']) ?></td><td><?= $user['status']==='active'?'Actif':'Bloqué' ?></td><td>
<?php if ($user['role'] !== 'admin'): ?>
<?php foreach ([$user['status']==='active'?'ban-user':'unban-user', 'user-delete'] as $action): ?>
<form method="post" action="index.php?page=<?= $action ?>" style="display:inline-block;margin:3px" onsubmit="return confirm('Confirmer cette action ?')">
<input type="hidden" name="id" value="<?= (int)$user['id'] ?>"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars(AuthController::token()) ?>">
<button type="submit" class="btn <?= $action==='unban-user'?'btn-primary':'btn-danger' ?>"><?= ['ban-user'=>'Ban','unban-user'=>'Déban','user-delete'=>'Supprimer'][$action] ?></button></form>
<?php endforeach; else: ?>Compte protégé<?php endif; ?>
</td></tr><?php endforeach; ?>
</tbody></table></div></div>
