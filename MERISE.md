# Modèle MERISE

## MCD — Modèle conceptuel des données

| Entité | Identifiant | Données principales |
|---|---|---|
| Utilisateur | `users.id` | nom, e-mail, mot de passe haché, rôle |
| Département | `departements.id` | nom, code, préfixe de matricule |
| Parcours | `parcours.id` | nom, département propriétaire |
| Étudiant | `students.student_id` | identité, naissance, sexe, contacts, département, parcours, photo, statut |
| Inscription | `inscriptions.id` | étudiant, année académique, type, statut, date |
| Cours | `cours.id` | nom, parcours, enseignant |
| Créneau | `emplois_du_temps.id` | cours, année académique, jour, heures, salle |

### Associations et cardinalités

- Un département possède **2 à N parcours** dans l’interface de gestion; chaque parcours appartient à **1 seul département**.
- Un département accueille **0 à N étudiants**; chaque étudiant est rattaché à **1 département**.
- Un parcours concerne **0 à N étudiants**; chaque étudiant suit **1 parcours** du même département.
- Un étudiant possède **0 à N inscriptions**; chaque inscription concerne **1 étudiant**.
- Un parcours propose **0 à N cours**; chaque cours appartient à **1 parcours**.
- Un cours peut avoir **0 à N créneaux** par année académique; chaque créneau concerne **1 cours**.
- Les utilisateurs (administrateur ou secrétaire) gèrent les opérations de l’application.

## MLD — Modèle logique des données

```text
USERS(
  id PK, nom, email UQ, mot_de_passe, role, created_at
)
DEPARTEMENTS(
  id PK, nom UQ, code UQ, prefixe UQ
)
PARCOURS(
  id PK, nom, departement_id FK -> DEPARTEMENTS.id,
  UQ(departement_id, nom), UQ(id, departement_id)
)
STUDENTS(
  student_id PK, nom, prenom, date_naissance NULL, sexe, email UQ,
  telephone, departement_id FK -> DEPARTEMENTS.id,
  parcours_id, photo, statut, created_at,
  FK(parcours_id, departement_id) -> PARCOURS(id, departement_id)
)
INSCRIPTIONS(
  id PK, student_id FK -> STUDENTS.student_id,
  annee_academique, type, statut, created_at,
  UQ(student_id, annee_academique)
)
COURS(
  id PK, nom, parcours_id FK -> PARCOURS.id, enseignant, created_at,
  UQ(parcours_id, nom)
)
EMPLOIS_DU_TEMPS(
  id PK, cours_id FK -> COURS.id, annee_academique, jour_semaine,
  heure_debut, heure_fin, salle, created_at
)
```

## MCT — Règles de gestion

- Le matricule de cinq chiffres est généré côté serveur; il n’est pas saisi par l’utilisateur.
- Le préfixe définit la plage et le prochain matricule disponible est calculé dans le département concerné.

| Département | Préfixe | Plage de matricules |
|---|---:|---:|
| Théologie | 10 | 10000–19999 |
| Gestion | 20 | 20000–29999 |
| Informatique | 30 | 30000–39999 |
| Communication | 40 | 40000–49999 |
| Droit | 50 | 50000–59999 |
| Langue anglaise | 60 | 60000–69999 |

- Le parcours et le département d’un étudiant doivent correspondre; une clé étrangère composite l’impose aussi dans MySQL.
- Une inscription est unique par étudiant et année académique.
- Les créneaux sont définis par parcours et année; les jours acceptés sont du lundi au samedi et l’heure de fin doit être postérieure à l’heure de début.
- Les chevauchements dans un même parcours ou une même salle sont refusés par le contrôleur.
- La fiche d’inscription imprimable est disponible uniquement lorsque le statut de l’inscription est « validée ».
- L’archivage conserve le dossier et évite la réutilisation du matricule.
- Les graphiques du tableau de bord utilisent les effectifs actifs par département/parcours et les inscriptions groupées par année académique.

## Modèle physique

Le schéma MySQL complet et les données de démonstration sont définis dans [`database/inscription.sql`](database/inscription.sql). Les tables utilisent InnoDB, le jeu de caractères `utf8mb4` et des clés étrangères; les mots de passe sont stockés sous forme hachée.
