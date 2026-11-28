# Installation et test de la gestion des comptes

1. Sauvegarder le projet et la base existants. Extraire ce ZIP dans htdocs/Wellora (index.php directement dans ce dossier).
2. Démarrer Apache et MySQL. La configuration utilise la base `counselor-db`, utilisateur root, mot de passe vide (config/database.php). Ne pas réimporter le dump si la base existe déjà.
3. Ouvrir http://localhost/Wellora/index.php?page=login. Le mode démo est supprimé. Le hash administrateur du dump fourni correspond à Admin123456 (admin@wellora.com). Si le compte a été modifié localement, utiliser son vrai mot de passe. Modifier ce mot de passe avant tout déploiement.
4. Si nécessaire, créer deux comptes fictifs dans phpMyAdmin, onglet SQL de counselor-db (ne pas utiliser de données personnelles) :

```sql
INSERT INTO users (nom, prenom, email, password, role, status) VALUES
('Test','Etudiant','student-test@example.test','$2y$12$YRMBMvYOJM62xIq2Fmgi.Ob3SEecvLiA1lkOqDWQ/Z/oZQYuO1SGm','student','active'),
('Test','Psychologue','counselor-test@example.test','$2y$12$YRMBMvYOJM62xIq2Fmgi.Ob3SEecvLiA1lkOqDWQ/Z/oZQYuO1SGm','counselor','active');
```

Mot de passe des deux comptes fictifs : WelloraTest123! (uniquement localhost).

5. Admin > Utilisateurs (MySQL) : Ban, puis vérifier status=blocked dans phpMyAdmin. Essayer de se connecter avec le compte banni : refus. Déban : connexion possible. Tester Supprimer sur un compte fictif. Les comptes admin sont protégés côté serveur.
6. Se connecter comme étudiant ou psychologue, cliquer Mon compte, saisir son mot de passe et confirmer la suppression. Vérifier disparition de la ligne et retour à l'accueil. Le formulaire ne prend aucun identifiant de compte : celui de la session est utilisé.
7. Tester une session déjà ouverte dans un second navigateur : après bannissement ou suppression, recharger une page protégée, la session est invalidée.

Le dump contient des clés étrangères ON DELETE CASCADE pour password_resets, user_activity et user_sessions. La suppression du compte efface aussi ces lignes liées. Les autres modules PsyConnect restent en mode démonstration localStorage. Les anciens écrans create/edit/show ne sont pas raccordés (hors tâche). L'inscription publique n'était pas implémentée dans le projet reçu.

Vérification effectuée : syntaxe de 47 fichiers PHP, getter/setter status, HTTP accueil et formulaire login 200, routes anonymes utilisateurs/ban 302, login-submit GET 405. Pas de test MySQL réel : pilote PDO MySQL indisponible dans l'environnement de vérification.
