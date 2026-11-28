## Structure front/back
Le point d’entrée unique est index.php à la racine : toutes les routes y sont définies. Les pages publiques et la connexion sont dans Views/front/, les dashboards dans Views/back/. Les dossiers Controllers/ et Models/ sont communs. Le mode démo local est activé dans Controllers/AuthController.php : Apache seul suffit pour visiter le site et accéder au dashboard admin. Pour réactiver MySQL, mettre DEMO_MODE à false et suivre les instructions ci-dessous.

# Wellora + PsyConnect

1. Copier le dossier Wellora dans htdocs (XAMPP), démarrer Apache et MySQL.
2. Importer database.sql dans phpMyAdmin si la base n’existe pas encore. Ne supprimez pas votre base existante. Ce SQL est reconstruit à partir des modèles, les archives ne contenaient aucun dump.
3. Vérifier config/database.php (par défaut root, mot de passe vide, counselor-db).
4. Si aucun admin n’existe, depuis le terminal dans Wellora : `php create_admin.php` (compte de développement admin@wellora.com / Admin123456 ; changer le mot de passe immédiatement).
5. Ouvrir http://localhost/Wellora/ puis se connecter. Admin → dashboard, student → patient, counselor → psychologue.

## Limites
Le CRUD utilisateurs Wellora reste en MySQL. Les rendez-vous, horaires, médecins et paramètres de PsyConnect restent des démonstrations localStorage ; ne pas utiliser avec des données médicales réelles. Les modèles PsyConnect étaient vides, et plusieurs pages HTML référencées n’étaient pas livrées. La branche CampaignsAndEvents contient une section événements statique, pas de CRUD campagnes. Les liens vers les pages absentes des dashboards sont signalés indisponibles. Les pages publiques originales sont conservées.
