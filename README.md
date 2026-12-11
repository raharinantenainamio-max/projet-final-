# Gestion des inscriptions étudiantes

Application web de gestion des inscriptions étudiantes, réalisée en PHP 8+ et MySQL. Elle permet de gérer les étudiants, les départements, les parcours, les comptes et les inscriptions annuelles.

## Fonctionnalités

- Tableau de bord avec effectifs, répartitions par département et parcours, et courbes par département et année académique.
- Gestion des étudiants et de leurs photos. Les départements disposent d’une page dédiée; les parcours et les utilisateurs restent dans la gestion des données.
- Liste des étudiants avec recherche, filtres par département/parcours, tri et pagination.
- Génération automatique des matricules selon le département.
- Inscriptions et réinscriptions avec historique et suivi de statut.
- Cours et emplois du temps par parcours, avec contrôle des chevauchements de créneaux.
- Recherche dans le planning et page de détail consultable pour chaque cours planifié.
- Fiche d’inscription imprimable pour les inscriptions validées, enregistrable en PDF depuis le navigateur.
- Corbeille avec restauration des dossiers, sans perte du matricule ni des inscriptions.
- Export des étudiants en CSV et export SQL réservé à l’administrateur.

## Installation locale (XAMPP)

1. Placer le dossier du projet dans `htdocs`.
2. Dans phpMyAdmin, importer `database/inscription.sql`. Le script crée la base `universite` et insère deux comptes, six départements, douze parcours et 20 étudiants. Les cours et emplois du temps sont ensuite ajoutés depuis l’application. **L’import supprime puis recrée les tables de l’application : ne le relancez pas sur une base contenant des données à conserver.**
3. Vérifier les paramètres MySQL dans `config.php` : hôte `127.0.0.1`, base `universite`, utilisateur `root`, mot de passe vide par défaut.
4. Ouvrir `http://localhost/<nom-du-dossier>/`.

Comptes de démonstration :

- Administrateur : `admin@gmail.com` / `admin123`
- Secrétaire : `secretaire@inscription.local` / `password`

La base précédente `gestion_inscriptions` est conservée sans modification comme sauvegarde. La table préexistante `etudiant` dans `universite` est conservée séparément; elle n’est pas automatiquement intégrée aux étudiants de l’application, car elle ne contient pas les informations obligatoires du dossier (date de naissance, sexe, département et parcours).

Ces identifiants sont destinés à une installation locale de démonstration. Changez les mots de passe avant toute mise en service réelle.

Si une installation issue des migrations ne contient encore aucun utilisateur, ouvrir `creer_admin.php` une seule fois pour créer l’administrateur, puis supprimer ce fichier du serveur.

## Structure

- `index.php` : contrôleur, actions CRUD et routeur des vues.
- `login.php`, `logout.php`, `creer_admin.php` : authentification et création initiale admin.
- `views/` : tableau de bord, formulaires, liste, détails, profil, inscriptions et points d’entrée d’export.
- `config.php` : connexion PDO; `includes/functions.php` : sécurité, validation, matricule et gestion des photos.
- `assets/` : styles et JavaScript; `uploads/` : photos validées.
- `database/inscription.sql` : schéma final et données de démonstration à importer dans phpMyAdmin.
- `migration_legacy.sql`, `migration_v2.sql`, `migration_v3.sql`, `migration_v4.sql`, `migration_v5.sql`, `migration_v6.sql`, `migration_v7.sql` : migrations séquentielles, à exécuter une seule fois et dans l’ordre sur une ancienne installation.
- `export_etudiants.php` : export CSV; `export_database.php` : export SQL réservé à l’administrateur.
- `MERISE.md` : dictionnaire de données et relations.

La mise à la corbeille conserve le dossier et son historique. Un étudiant peut être restauré depuis la corbeille, et son matricule ne sera jamais réattribué. Les clés étrangères refusent la suppression d’un département ou parcours encore utilisé. Les photos acceptées sont JPEG, PNG et WEBP, avec une limite de 2 Mo.

## Vérification

Le jeu de données SQL contient 20 étudiants et chaque département possède au moins deux parcours. Les matricules sont générés automatiquement par département : Théologie `10000–19999`, Gestion `20000–29999`, Informatique `30000–39999`, Communication `40000–49999`, Droit `50000–59999` et Langue anglaise `60000–69999`. Le parcours doit appartenir au département sélectionné. Les mots de passe sont hachés, les actions POST utilisent CSRF et les requêtes PDO sont préparées.

Pour une base existante déjà migrée jusqu’à la version 4, exécutez `migration_v5.sql` dans phpMyAdmin afin d’ajouter les tables des cours et des emplois du temps sans toucher aux données existantes. Pour une base migrée jusqu’à la version 5, exécutez `migration_v6.sql` afin de rendre facultative la date de naissance sans modifier les données existantes. Pour une base migrée jusqu’à la version 6, exécutez `migration_v7.sql` afin d’ajouter les contraintes de validation des jours et des heures de planning. Le nom, le prénom, le sexe et l’adresse e-mail sont requis; le département et le parcours restent nécessaires pour générer le matricule.
