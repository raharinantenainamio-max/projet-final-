<?php
declare(strict_types=1);

session_set_cookie_params([
    'httponly' => true,
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'samesite' => 'Lax',
]);
session_start();
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/config.php';
require_login();

$view = is_string($_GET['view'] ?? null) ? $_GET['view'] : 'dashboard';
$views = ['dashboard', 'ajouter', 'liste', 'corbeille', 'detail', 'modifier', 'supprimer', 'gestion', 'departements', 'emploi', 'cours_detail', 'inscriptions', 'fiche_inscription', 'carte_etudiant', 'profil'];
if (!in_array($view, $views, true)) {
    $view = 'dashboard';
}
$user = $_SESSION['user'];
$pendingPhoto = null;

if (in_array($view, ['gestion', 'departements'], true) && $user['role'] !== 'admin') {
    set_flash('error', 'La gestion des données est réservée aux administrateurs.');
    redirect_to('index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = post_value('action');
    $returnView = post_value('return_view');
    $returnStudentId = filter_var($_POST['student_id'] ?? null, FILTER_VALIDATE_INT);
    if (!in_array($returnView, $views, true)) {
        $returnView = 'dashboard';
    }
    $returnUrl = 'index.php?view=' . rawurlencode($returnView);
    if ($returnStudentId && in_array($returnView, ['detail', 'modifier', 'supprimer'], true)) {
        $returnUrl .= '&id=' . $returnStudentId;
    }

    try {
        verify_csrf();

        if ($action === 'student_create' || $action === 'student_update') {
            $student = validate_student_input();
            $photo = store_student_photo(isset($_FILES['photo']) ? $_FILES['photo'] : null);
            $pendingPhoto = $photo;
            if ($action === 'student_create') {
                $pdo->beginTransaction();
                $studentId = generate_student_id($pdo, (int) $student['departement_id']);
                $statement = $pdo->prepare('SELECT COUNT(*) FROM parcours WHERE id=? AND departement_id=?');
                $statement->execute([$student['parcours_id'], $student['departement_id']]);
                if ((int) $statement->fetchColumn() !== 1) {
                    throw new RuntimeException('Le parcours sélectionné ne correspond pas au département.');
                }
                $statement = $pdo->prepare(
                    'INSERT INTO students (student_id, nom, prenom, date_naissance, sexe, email, telephone,
                     departement_id, parcours_id, photo) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
                );
                $statement->execute([
                    $studentId, $student['nom'], $student['prenom'], $student['date_naissance'] ?: null,
                    $student['sexe'], $student['email'], $student['telephone'] ?: null,
                    $student['departement_id'], $student['parcours_id'], $photo,
                ]);
                $pdo->commit();
                $pendingPhoto = null;
                set_flash('success', 'Étudiant enregistré. Matricule : ' . $studentId . '.');
                redirect_to('index.php?view=detail&id=' . $studentId);
            }

            $id = filter_var($_POST['student_id'] ?? null, FILTER_VALIDATE_INT);
            if (!$id) {
                throw new RuntimeException('Matricule invalide.');
            }
            $statement = $pdo->prepare('SELECT departement_id, photo FROM students WHERE student_id=?');
            $statement->execute([$id]);
            $existing = $statement->fetch();
            if (!$existing || (int) $existing['departement_id'] !== (int) $student['departement_id']) {
                throw new RuntimeException('Le département ne peut pas être modifié, car il détermine le matricule.');
            }
            $statement = $pdo->prepare('SELECT COUNT(*) FROM parcours WHERE id=? AND departement_id=?');
            $statement->execute([$student['parcours_id'], $student['departement_id']]);
            if ((int) $statement->fetchColumn() !== 1) {
                throw new RuntimeException('Le parcours sélectionné ne correspond pas au département.');
            }
            $newPhoto = $photo ?? $existing['photo'];
            $statement = $pdo->prepare(
                'UPDATE students SET nom=?, prenom=?, date_naissance=?, sexe=?, email=?, telephone=?,
                 parcours_id=?, photo=? WHERE student_id=?'
            );
            $statement->execute([
                $student['nom'], $student['prenom'], $student['date_naissance'] ?: null, $student['sexe'],
                $student['email'], $student['telephone'] ?: null, $student['parcours_id'], $newPhoto, $id,
            ]);
            $pendingPhoto = null;
            if ($photo !== null && $existing['photo'] !== null) {
                remove_student_photo($existing['photo']);
            }
            set_flash('success', 'Dossier étudiant mis à jour.');
            redirect_to('index.php?view=detail&id=' . $id);
        }

        if ($action === 'student_archive') {
            $id = filter_var($_POST['student_id'] ?? null, FILTER_VALIDATE_INT);
            if (!$id) {
                throw new RuntimeException('Matricule invalide.');
            }
            $statement = $pdo->prepare("UPDATE students SET statut='archive' WHERE student_id=? AND statut='actif'");
            $statement->execute([$id]);
            if ($statement->rowCount() !== 1) {
                throw new RuntimeException('Cet étudiant est déjà dans la corbeille ou introuvable.');
            }
            set_flash('success', 'Étudiant déplacé vers la corbeille. Ses inscriptions et son matricule sont conservés.');
            redirect_to('index.php?view=corbeille');
        }

        if ($action === 'student_restore') {
            $id = filter_var($_POST['student_id'] ?? null, FILTER_VALIDATE_INT);
            if (!$id) {
                throw new RuntimeException('Matricule invalide.');
            }
            $statement = $pdo->prepare("UPDATE students SET statut='actif' WHERE student_id=? AND statut='archive'");
            $statement->execute([$id]);
            if ($statement->rowCount() !== 1) {
                throw new RuntimeException('Cet étudiant n’est plus dans la corbeille ou est introuvable.');
            }
            set_flash('success', 'Étudiant restauré. Son matricule et son historique sont conservés.');
            redirect_to('index.php?view=corbeille');
        }

        if ($action === 'course_save') {
            require_admin();
            $rawId = post_value('id');
            $id = $rawId === '' ? null : filter_var($rawId, FILTER_VALIDATE_INT);
            $name = post_value('nom');
            $pathwayId = filter_var($_POST['parcours_id'] ?? null, FILTER_VALIDATE_INT);
            $teacher = post_value('enseignant');
            if (($rawId !== '' && !$id) || $name === '' || strlen($name) > 120
                || !$pathwayId || strlen($teacher) > 120) {
                throw new RuntimeException('Vérifiez le cours, le parcours et le nom de l’enseignant.');
            }
            $statement = $pdo->prepare('SELECT COUNT(*) FROM parcours WHERE id=?');
            $statement->execute([$pathwayId]);
            if ((int) $statement->fetchColumn() !== 1) {
                throw new RuntimeException('Le parcours sélectionné est introuvable.');
            }
            if ($id === null) {
                $statement = $pdo->prepare('INSERT INTO cours (nom, parcours_id, enseignant) VALUES (?, ?, ?)');
                $statement->execute([$name, $pathwayId, $teacher !== '' ? $teacher : null]);
            } else {
                $statement = $pdo->prepare('UPDATE cours SET nom=?, parcours_id=?, enseignant=? WHERE id=?');
                $statement->execute([$name, $pathwayId, $teacher !== '' ? $teacher : null, $id]);
            }
            set_flash('success', 'Cours enregistré.');
            redirect_to('index.php?view=emploi');
        }

        if ($action === 'course_delete') {
            require_admin();
            $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
            if (!$id) {
                throw new RuntimeException('Identifiant de cours invalide.');
            }
            $statement = $pdo->prepare('SELECT COUNT(*) FROM emplois_du_temps WHERE cours_id=?');
            $statement->execute([$id]);
            if ((int) $statement->fetchColumn() > 0) {
                throw new RuntimeException('Supprimez d’abord les créneaux de ce cours.');
            }
            $statement = $pdo->prepare('DELETE FROM cours WHERE id=?');
            $statement->execute([$id]);
            set_flash('success', 'Cours supprimé.');
            redirect_to('index.php?view=emploi');
        }

        if ($action === 'schedule_save') {
            require_admin();
            $courseId = filter_var($_POST['cours_id'] ?? null, FILTER_VALIDATE_INT);
            $year = post_value('annee_academique');
            $day = filter_var($_POST['jour_semaine'] ?? null, FILTER_VALIDATE_INT);
            $start = post_value('heure_debut');
            $end = post_value('heure_fin');
            $room = post_value('salle');
            $startTime = DateTime::createFromFormat('!H:i', $start);
            $endTime = DateTime::createFromFormat('!H:i', $end);
            if (!$courseId || !$day || $day < 1 || $day > 6
                || !preg_match('/^(\d{4})-(\d{4})$/', $year, $match)
                || (int) $match[2] !== (int) $match[1] + 1
                || !$startTime || $startTime->format('H:i') !== $start
                || !$endTime || $endTime->format('H:i') !== $end
                || $end <= $start || strlen($room) > 100) {
                throw new RuntimeException('Vérifiez le cours, l’année, le jour et les heures du créneau.');
            }
            $statement = $pdo->prepare('SELECT parcours_id FROM cours WHERE id=?');
            $statement->execute([$courseId]);
            $pathwayId = $statement->fetchColumn();
            if ($pathwayId === false) {
                throw new RuntimeException('Le cours sélectionné est introuvable.');
            }

            $conflictSql = 'SELECT COUNT(*) FROM emplois_du_temps e
                JOIN cours c ON c.id=e.cours_id
                WHERE e.annee_academique=? AND e.jour_semaine=?
                AND e.heure_debut < ? AND e.heure_fin > ? AND (c.parcours_id=?';
            $conflictParams = [$year, $day, $end, $start, $pathwayId];
            if ($room !== '') {
                $conflictSql .= ' OR e.salle=?';
                $conflictParams[] = $room;
            }
            $conflictSql .= ')';
            $statement = $pdo->prepare($conflictSql);
            $statement->execute($conflictParams);
            if ((int) $statement->fetchColumn() > 0) {
                throw new RuntimeException('Ce créneau chevauche déjà un cours du même parcours ou de la même salle.');
            }

            $statement = $pdo->prepare(
                'INSERT INTO emplois_du_temps (cours_id, annee_academique, jour_semaine, heure_debut, heure_fin, salle)
                 VALUES (?, ?, ?, ?, ?, ?)'
            );
            $statement->execute([$courseId, $year, $day, $start, $end, $room !== '' ? $room : null]);
            set_flash('success', 'Créneau ajouté à l’emploi du temps.');
            redirect_to('index.php?view=emploi&annee_academique=' . rawurlencode($year));
        }

        if ($action === 'schedule_delete') {
            require_admin();
            $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
            if (!$id) {
                throw new RuntimeException('Identifiant de créneau invalide.');
            }
            $statement = $pdo->prepare('DELETE FROM emplois_du_temps WHERE id=?');
            $statement->execute([$id]);
            $year = post_value('annee_academique');
            set_flash('success', 'Créneau supprimé.');
            $redirect = 'index.php?view=emploi';
            if (preg_match('/^(\d{4})-(\d{4})$/', $year, $match)
                && (int) $match[2] === (int) $match[1] + 1) {
                $redirect .= '&annee_academique=' . rawurlencode($year);
            }
            redirect_to($redirect);
        }

        if ($action === 'management_save') {
            require_admin();
            $entity = post_value('entity');
            $id = post_value('id');
            if ($entity === 'departement') {
                $name = post_value('nom');
                $code = strtoupper(post_value('code'));
                $prefix = filter_var($_POST['prefixe'] ?? null, FILTER_VALIDATE_INT);
                if ($name === '' || $code === '' || strlen($code) > 10 || !$prefix || $prefix < 10 || $prefix > 99) {
                    throw new RuntimeException('Vérifiez le nom du département, le code et le préfixe.');
                }
                if ($id === '') {
                    $first = post_value('parcours_1');
                    $second = post_value('parcours_2');
                    if ($first === '' || $second === '' || $first === $second) {
                        throw new RuntimeException('Un nouveau département doit comporter deux parcours distincts.');
                    }
                    $pdo->beginTransaction();
                    $statement = $pdo->prepare('INSERT INTO departements (nom, code, prefixe) VALUES (?, ?, ?)');
                    $statement->execute([$name, $code, $prefix]);
                    $departmentId = (int) $pdo->lastInsertId();
                    $statement = $pdo->prepare('INSERT INTO parcours (nom, departement_id) VALUES (?, ?)');
                    $statement->execute([$first, $departmentId]);
                    $statement->execute([$second, $departmentId]);
                    $pdo->commit();
                } else {
                    $statement = $pdo->prepare('SELECT prefixe FROM departements WHERE id=?');
                    $statement->execute([$id]);
                    $oldPrefix = $statement->fetchColumn();
                    $statement = $pdo->prepare('SELECT COUNT(*) FROM students WHERE departement_id=?');
                    $statement->execute([$id]);
                    if ($oldPrefix !== false && (int) $oldPrefix !== $prefix && (int) $statement->fetchColumn() > 0) {
                        throw new RuntimeException('Le préfixe ne peut pas être modifié après la création de matricules.');
                    }
                    $statement = $pdo->prepare('UPDATE departements SET nom=?, code=?, prefixe=? WHERE id=?');
                    $statement->execute([$name, $code, $prefix, $id]);
                }
            } elseif ($entity === 'parcours') {
                $name = post_value('nom');
                $departmentId = filter_var($_POST['departement_id'] ?? null, FILTER_VALIDATE_INT);
                if ($name === '' || !$departmentId) {
                    throw new RuntimeException('Veuillez renseigner le nom du parcours et le département.');
                }
                if ($id !== '') {
                    $statement = $pdo->prepare('SELECT departement_id FROM parcours WHERE id=?');
                    $statement->execute([$id]);
                    $oldDepartmentId = $statement->fetchColumn();
                    if ($oldDepartmentId !== false && (int) $oldDepartmentId !== (int) $departmentId) {
                        $statement = $pdo->prepare('SELECT COUNT(*) FROM parcours WHERE departement_id=?');
                        $statement->execute([$oldDepartmentId]);
                        if ((int) $statement->fetchColumn() <= 2) {
                            throw new RuntimeException('Chaque département doit conserver au moins deux parcours.');
                        }
                    }
                    $statement = $pdo->prepare('UPDATE parcours SET nom=?, departement_id=? WHERE id=?');
                    $statement->execute([$name, $departmentId, $id]);
                } else {
                    $statement = $pdo->prepare('INSERT INTO parcours (nom, departement_id) VALUES (?, ?)');
                    $statement->execute([$name, $departmentId]);
                }
            } elseif ($entity === 'user') {
                $name = post_value('nom');
                $email = post_value('email');
                $role = post_value('role');
                $password = post_raw('mot_de_passe');
                if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)
                    || !in_array($role, ['admin', 'secretaire'], true)
                    || ($id === '' && strlen($password) < 8)
                    || ($password !== '' && strlen($password) < 8)) {
                    throw new RuntimeException('Vérifiez le nom, l’adresse e-mail, le rôle et le mot de passe (8 caractères minimum).');
                }
                if ($id !== '' && (int) $id === (int) $user['id']
                    && $user['role'] === 'admin' && $role !== 'admin') {
                    throw new RuntimeException('Vous ne pouvez pas retirer le rôle administrateur du compte utilisé actuellement.');
                }
                if ($id === '') {
                    $statement = $pdo->prepare('INSERT INTO users (nom, email, mot_de_passe, role) VALUES (?, ?, ?, ?)');
                    $statement->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), $role]);
                } elseif ($password !== '') {
                    $statement = $pdo->prepare('UPDATE users SET nom=?, email=?, mot_de_passe=?, role=? WHERE id=?');
                    $statement->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), $role, $id]);
                } else {
                    $statement = $pdo->prepare('UPDATE users SET nom=?, email=?, role=? WHERE id=?');
                    $statement->execute([$name, $email, $role, $id]);
                }
            } else {
                throw new RuntimeException('Type de données inconnu.');
            }
            set_flash('success', 'Modifications enregistrées.');
            redirect_to('index.php?view=' . ($entity === 'departement' ? 'departements' : 'gestion'));
        }

        if ($action === 'management_delete') {
            require_admin();
            $entity = post_value('entity');
            $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
            $tables = ['departement' => 'departements', 'parcours' => 'parcours', 'user' => 'users'];
            if (!$id || !isset($tables[$entity])) {
                throw new RuntimeException('Données ou identifiant invalides.');
            }
            if ($entity === 'parcours') {
                $statement = $pdo->prepare('SELECT departement_id FROM parcours WHERE id=?');
                $statement->execute([$id]);
                $departmentId = $statement->fetchColumn();
                $statement = $pdo->prepare('SELECT COUNT(*) FROM parcours WHERE departement_id=?');
                $statement->execute([$departmentId]);
                if ($departmentId === false || (int) $statement->fetchColumn() <= 2) {
                    throw new RuntimeException('Chaque département doit conserver au moins deux parcours.');
                }
            }
            if ($entity === 'user' && (int) $id === (int) $user['id']) {
                throw new RuntimeException('Vous ne pouvez pas supprimer le compte que vous utilisez actuellement.');
            }
            $statement = $pdo->prepare('DELETE FROM ' . $tables[$entity] . ' WHERE id=?');
            $statement->execute([$id]);
            set_flash('success', 'Donnée supprimée.');
            redirect_to('index.php?view=' . ($entity === 'departement' ? 'departements' : 'gestion'));
        }

        if ($action === 'enrollment_save') {
            $studentId = filter_var($_POST['student_id'] ?? null, FILTER_VALIDATE_INT);
            $year = post_value('annee_academique');
            $status = post_value('statut');
            if (!$studentId || !preg_match('/^(\d{4})-(\d{4})$/', $year, $match)
                || (int) $match[2] !== (int) $match[1] + 1
                || !in_array($status, ['en_attente', 'validee', 'refusee'], true)) {
                throw new RuntimeException('Vérifiez le matricule, l’année (AAAA-AAAA) et le statut.');
            }
            $statement = $pdo->prepare("SELECT COUNT(*) FROM students WHERE student_id=? AND statut='actif'");
            $statement->execute([$studentId]);
            if ((int) $statement->fetchColumn() !== 1) {
                throw new RuntimeException('Seuls les étudiants actifs peuvent être inscrits ou réinscrits.');
            }
            $statement = $pdo->prepare('SELECT COUNT(*) FROM inscriptions WHERE student_id=?');
            $statement->execute([$studentId]);
            $type = (int) $statement->fetchColumn() > 0 ? 'reinscription' : 'inscription';
            $statement = $pdo->prepare(
                'INSERT INTO inscriptions (student_id, annee_academique, type, statut) VALUES (?, ?, ?, ?)'
            );
            $statement->execute([$studentId, $year, $type, $status]);
            set_flash('success', french_status_label($type) . ' enregistrée pour l’année ' . $year . '.');
            redirect_to('index.php?view=inscriptions');
        }

        if ($action === 'enrollment_status') {
            require_admin();
            $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
            $status = post_value('statut');
            if (!$id || !in_array($status, ['en_attente', 'validee', 'refusee'], true)) {
                throw new RuntimeException('Statut ou identifiant invalide.');
            }
            $statement = $pdo->prepare('UPDATE inscriptions SET statut=? WHERE id=?');
            $statement->execute([$status, $id]);
            set_flash('success', 'Statut mis à jour.');
            redirect_to('index.php?view=inscriptions');
        }

        if ($action === 'profile_save') {
            $name = post_value('nom');
            $email = post_value('email');
            $password = post_raw('mot_de_passe');
            if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)
                || ($password !== '' && strlen($password) < 8)) {
                throw new RuntimeException('Vérifiez le nom, l’adresse e-mail et le mot de passe (8 caractères minimum).');
            }
            if ($password !== '') {
                $statement = $pdo->prepare('UPDATE users SET nom=?, email=?, mot_de_passe=? WHERE id=?');
                $statement->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), $user['id']]);
            } else {
                $statement = $pdo->prepare('UPDATE users SET nom=?, email=? WHERE id=?');
                $statement->execute([$name, $email, $user['id']]);
            }
            $_SESSION['user']['nom'] = $name;
            $_SESSION['user']['email'] = $email;
            set_flash('success', 'Profil mis à jour.');
            redirect_to('index.php?view=profil');
        }

        throw new RuntimeException('Action inconnue.');
    } catch (RuntimeException $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        $message = $exception->getMessage();
        if ($pendingPhoto !== null) {
            try {
                remove_student_photo($pendingPhoto);
            } catch (RuntimeException $cleanupException) {
                $message .= ' ' . $cleanupException->getMessage();
            }
        }
        set_flash('error', $message);
        redirect_to($returnUrl);
    } catch (PDOException $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        $message = (string) $exception->getCode() === '23000'
            ? 'Cette valeur existe déjà ou est encore utilisée par un étudiant.'
            : 'Une erreur de base de données est survenue. Vérifiez les données puis réessayez.';
        if ($pendingPhoto !== null) {
            try {
                remove_student_photo($pendingPhoto);
            } catch (RuntimeException $cleanupException) {
                $message .= ' ' . $cleanupException->getMessage();
            }
        }
        set_flash('error', $message);
        redirect_to($returnUrl);
    }
}

$departments = $pdo->query('SELECT id, nom, code, prefixe FROM departements ORDER BY nom')->fetchAll();
$pathways = $pdo->query(
    'SELECT p.id, p.nom, p.departement_id, d.code FROM parcours p
     JOIN departements d ON d.id=p.departement_id ORDER BY d.nom, p.nom'
)->fetchAll();
$student = null;
$students = [];
$inscriptions = [];
$management = [];
$studentSchedule = [];
$courses = [];
$schedules = [];
$courseDetail = null;
$courseDetailSchedules = [];
$courseStats = ['courses' => 0, 'slots' => 0, 'pathways' => 0, 'today' => 0];
$searchTerm = '';
$fiche = null;
$currentAcademicYear = date('Y') . '-' . (date('Y') + 1);

if (in_array($view, ['detail', 'modifier', 'supprimer', 'carte_etudiant'], true)) {
    $studentId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
    if (!$studentId) {
        set_flash('error', 'Matricule invalide.');
        redirect_to('index.php?view=liste');
    }
    $statement = $pdo->prepare(
        'SELECT s.*, d.nom AS departement, d.code, p.nom AS parcours FROM students s
         JOIN departements d ON d.id=s.departement_id JOIN parcours p ON p.id=s.parcours_id
         WHERE s.student_id=?'
    );
    $statement->execute([$studentId]);
    $student = $statement->fetch();
    if (!$student) {
        set_flash('error', 'Étudiant introuvable.');
        redirect_to('index.php?view=liste');
    }
    if ($view === 'detail') {
        $statement = $pdo->prepare('SELECT * FROM inscriptions WHERE student_id=? ORDER BY annee_academique DESC');
        $statement->execute([$studentId]);
        $inscriptions = $statement->fetchAll();
        $statement = $pdo->prepare(
            'SELECT e.jour_semaine, e.heure_debut, e.heure_fin, e.salle, c.nom AS cours, c.enseignant
             FROM emplois_du_temps e JOIN cours c ON c.id=e.cours_id
             WHERE c.parcours_id=? AND e.annee_academique=?
             ORDER BY e.jour_semaine, e.heure_debut'
        );
        $statement->execute([$student['parcours_id'], $currentAcademicYear]);
        $studentSchedule = $statement->fetchAll();
    }
}

if ($view === 'cours_detail') {
    $courseId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
    if (!$courseId) {
        set_flash('error', 'Cours invalide.');
        redirect_to('index.php?view=emploi');
    }
    $statement = $pdo->prepare(
        'SELECT c.id, c.nom, c.enseignant, p.nom AS parcours, d.nom AS departement
         FROM cours c JOIN parcours p ON p.id=c.parcours_id
         JOIN departements d ON d.id=p.departement_id
         WHERE c.id=?'
    );
    $statement->execute([$courseId]);
    $courseDetail = $statement->fetch();
    if (!$courseDetail) {
        set_flash('error', 'Cours introuvable.');
        redirect_to('index.php?view=emploi');
    }
    $statement = $pdo->prepare(
        'SELECT id, annee_academique, jour_semaine, heure_debut, heure_fin, salle
         FROM emplois_du_temps WHERE cours_id=?
         ORDER BY annee_academique DESC, jour_semaine, heure_debut'
    );
    $statement->execute([$courseId]);
    $courseDetailSchedules = $statement->fetchAll();
}

if ($view === 'emploi') {
    $scheduleYear = is_string($_GET['annee_academique'] ?? null)
        ? trim($_GET['annee_academique'])
        : $currentAcademicYear;
    if (!preg_match('/^(\d{4})-(\d{4})$/', $scheduleYear, $match)
        || (int) $match[2] !== (int) $match[1] + 1) {
        set_flash('error', 'Année académique invalide.');
        redirect_to('index.php?view=emploi');
    }

    $selectedPathwayId = null;
    if (isset($_GET['parcours_id']) && $_GET['parcours_id'] !== '') {
        $selectedPathwayId = filter_var($_GET['parcours_id'], FILTER_VALIDATE_INT);
        if (!$selectedPathwayId) {
            set_flash('error', 'Parcours invalide.');
            redirect_to('index.php?view=emploi');
        }
        $statement = $pdo->prepare('SELECT COUNT(*) FROM parcours WHERE id=?');
        $statement->execute([$selectedPathwayId]);
        if ((int) $statement->fetchColumn() !== 1) {
            set_flash('error', 'Parcours introuvable.');
            redirect_to('index.php?view=emploi');
        }
    }
    $searchTerm = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';

    $courses = $pdo->query(
        'SELECT c.id, c.nom, c.enseignant, c.parcours_id, p.nom AS parcours, d.nom AS departement
         FROM cours c JOIN parcours p ON p.id=c.parcours_id
         JOIN departements d ON d.id=p.departement_id
         ORDER BY d.nom, p.nom, c.nom'
    )->fetchAll();
    $scheduleSql = 'SELECT e.id, e.annee_academique, e.jour_semaine, e.heure_debut, e.heure_fin, e.salle,
                           c.id AS course_id, c.nom AS cours, c.enseignant,
                           p.id AS parcours_id, p.nom AS parcours, d.nom AS departement
                    FROM emplois_du_temps e JOIN cours c ON c.id=e.cours_id
                    JOIN parcours p ON p.id=c.parcours_id
                    JOIN departements d ON d.id=p.departement_id
                    WHERE e.annee_academique=?';
    $scheduleParams = [$scheduleYear];
    if ($selectedPathwayId !== null) {
        $scheduleSql .= ' AND p.id=?';
        $scheduleParams[] = $selectedPathwayId;
    }
    if ($searchTerm !== '') {
        $scheduleSql .= ' AND (c.nom LIKE ? OR c.enseignant LIKE ? OR p.nom LIKE ? OR d.nom LIKE ? OR e.salle LIKE ?)';
        $searchPattern = '%' . $searchTerm . '%';
        array_push($scheduleParams, $searchPattern, $searchPattern, $searchPattern, $searchPattern, $searchPattern);
    }
    $scheduleSql .= ' ORDER BY d.nom, p.nom, e.jour_semaine, e.heure_debut';
    $statement = $pdo->prepare($scheduleSql);
    $statement->execute($scheduleParams);
    $schedules = $statement->fetchAll();
    $courseStats['slots'] = count($schedules);
    $courseIds = [];
    $pathwayIds = [];
    $roomNames = [];
    foreach ($schedules as $schedule) {
        $courseIds[] = (int) $schedule['course_id'];
        $pathwayIds[] = (int) $schedule['parcours_id'];
        if ($schedule['salle'] !== null && $schedule['salle'] !== '') {
            $roomNames[] = $schedule['salle'];
        }
        if ((int) $schedule['jour_semaine'] === (int) date('N')) {
            $courseStats['today']++;
        }
    }
    $courseStats['courses'] = count(array_unique($courseIds));
    $courseStats['pathways'] = count(array_unique($pathwayIds));
    $courseStats['rooms'] = count(array_unique($roomNames));
}

if ($view === 'fiche_inscription') {
    $enrollmentId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
    if (!$enrollmentId) {
        set_flash('error', 'Inscription invalide.');
        redirect_to('index.php?view=inscriptions');
    }
    $statement = $pdo->prepare(
        'SELECT i.id, i.student_id, i.annee_academique, i.type, i.statut, i.created_at,
                s.nom, s.prenom, s.date_naissance, s.sexe, s.email, s.telephone, s.photo,
                d.nom AS departement, d.code, p.nom AS parcours
         FROM inscriptions i JOIN students s ON s.student_id=i.student_id
         JOIN departements d ON d.id=s.departement_id JOIN parcours p ON p.id=s.parcours_id
         WHERE i.id=? AND i.statut=\'validee\''
    );
    $statement->execute([$enrollmentId]);
    $fiche = $statement->fetch();
    if (!$fiche) {
        set_flash('error', 'La fiche est disponible uniquement pour une inscription validée.');
        redirect_to('index.php?view=inscriptions');
    }
}

if ($view === 'dashboard') {
    $stats = [
        'students' => (int) $pdo->query("SELECT COUNT(*) FROM students WHERE statut='actif'")->fetchColumn(),
        'departments' => (int) $pdo->query('SELECT COUNT(*) FROM departements')->fetchColumn(),
        'pathways' => (int) $pdo->query('SELECT COUNT(*) FROM parcours')->fetchColumn(),
        'courses' => (int) $pdo->query('SELECT COUNT(*) FROM cours')->fetchColumn(),
        'enrollments' => (int) $pdo->query(
            'SELECT COUNT(*) FROM inscriptions WHERE created_at >= DATE_FORMAT(CURRENT_DATE, "%Y-%m-01")'
        )->fetchColumn(),
    ];
    $distribution = $pdo->query(
        "SELECT d.nom, d.code, COUNT(s.student_id) AS total FROM departements d
         LEFT JOIN students s ON s.departement_id=d.id AND s.statut='actif'
         GROUP BY d.id, d.nom, d.code ORDER BY total DESC"
    )->fetchAll();
    $departmentCurve = $pdo->query(
        "SELECT d.nom, d.prefixe, COUNT(s.student_id) AS total FROM departements d
         LEFT JOIN students s ON s.departement_id=d.id AND s.statut='actif'
         GROUP BY d.id, d.nom, d.prefixe ORDER BY d.prefixe"
    )->fetchAll();
    $pathwayDistribution = $pdo->query(
        "SELECT p.nom, d.code, COUNT(s.student_id) AS total FROM parcours p
         JOIN departements d ON d.id=p.departement_id
         LEFT JOIN students s ON s.parcours_id=p.id AND s.statut='actif'
         GROUP BY p.id, p.nom, d.code ORDER BY total DESC"
    )->fetchAll();
    $enrollmentTrend = $pdo->query(
        'SELECT annee_academique, COUNT(*) AS total FROM inscriptions
         GROUP BY annee_academique ORDER BY annee_academique'
    )->fetchAll();
    $latest = $pdo->query(
        "SELECT student_id, nom, prenom, email FROM students WHERE statut='actif'
         ORDER BY created_at DESC LIMIT 8"
    )->fetchAll();
    $latestEnrollments = $pdo->query(
        'SELECT i.id, i.student_id, i.annee_academique, i.type, i.statut, i.created_at,
                s.nom, s.prenom
         FROM inscriptions i JOIN students s ON s.student_id=i.student_id
         ORDER BY i.created_at DESC, i.id DESC LIMIT 8'
    )->fetchAll();
}

if ($view === 'liste') {
    $search = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
    $selectedDepartmentId = null;
    $selectedPathwayId = null;
    $sort = is_string($_GET['sort'] ?? null) ? $_GET['sort'] : 'recent';
    $sortOrders = [
        'recent' => 's.created_at DESC, s.student_id DESC',
        'name' => 's.nom ASC, s.prenom ASC',
        'matricule' => 's.student_id DESC',
    ];
    if (!isset($sortOrders[$sort])) {
        set_flash('error', 'Tri des étudiants invalide.');
        redirect_to('index.php?view=liste');
    }
    foreach (['departement_id', 'parcours_id'] as $parameter) {
        if (isset($_GET[$parameter]) && $_GET[$parameter] !== '') {
            $id = filter_var($_GET[$parameter], FILTER_VALIDATE_INT);
            if (!$id) {
                set_flash('error', 'Filtre étudiant invalide.');
                redirect_to('index.php?view=liste');
            }
            if ($parameter === 'departement_id') {
                $statement = $pdo->prepare('SELECT COUNT(*) FROM departements WHERE id=?');
            } else {
                $statement = $pdo->prepare('SELECT COUNT(*) FROM parcours WHERE id=?');
            }
            $statement->execute([$id]);
            if ((int) $statement->fetchColumn() !== 1) {
                set_flash('error', 'Le filtre sélectionné est introuvable.');
                redirect_to('index.php?view=liste');
            }
            if ($parameter === 'departement_id') {
                $selectedDepartmentId = (int) $id;
            } else {
                $selectedPathwayId = (int) $id;
            }
        }
    }
    $studentFilters = ['s.statut=?'];
    $studentParams = ['actif'];
    if ($selectedDepartmentId !== null) {
        $studentFilters[] = 's.departement_id=?';
        $studentParams[] = $selectedDepartmentId;
    }
    if ($selectedPathwayId !== null) {
        $studentFilters[] = 's.parcours_id=?';
        $studentParams[] = $selectedPathwayId;
    }
    if ($search !== '') {
        $studentFilters[] = '(CAST(s.student_id AS CHAR) LIKE ? OR s.nom LIKE ? OR s.prenom LIKE ? OR s.email LIKE ? OR d.nom LIKE ? OR p.nom LIKE ?)';
        $term = '%' . $search . '%';
        array_push($studentParams, $term, $term, $term, $term, $term, $term);
    }
    $filterSql = implode(' AND ', $studentFilters);
    $page = max(1, (int) ($_GET['page'] ?? 1));
    $perPage = 10;
    $fromSql = ' FROM students s JOIN departements d ON d.id=s.departement_id
                 JOIN parcours p ON p.id=s.parcours_id';
    $statement = $pdo->prepare('SELECT COUNT(*)' . $fromSql . ' WHERE ' . $filterSql);
    $statement->execute($studentParams);
    $totalStudents = (int) $statement->fetchColumn();
    $activeStudentCount = (int) $pdo->query("SELECT COUNT(*) FROM students WHERE statut='actif'")->fetchColumn();
    $archivedStudentCount = (int) $pdo->query("SELECT COUNT(*) FROM students WHERE statut='archive'")->fetchColumn();
    $offset = ($page - 1) * $perPage;
    $statement = $pdo->prepare(
        'SELECT s.*, d.nom AS departement, d.code, p.nom AS parcours' . $fromSql .
        ' WHERE ' . $filterSql . ' ORDER BY ' . $sortOrders[$sort] .
        ' LIMIT ' . $perPage . ' OFFSET ' . $offset
    );
    $statement->execute($studentParams);
    $students = $statement->fetchAll();
    $listQuery = ['view' => 'liste', 'sort' => $sort];
    if ($search !== '') {
        $listQuery['q'] = $search;
    }
    if ($selectedDepartmentId !== null) {
        $listQuery['departement_id'] = $selectedDepartmentId;
    }
    if ($selectedPathwayId !== null) {
        $listQuery['parcours_id'] = $selectedPathwayId;
    }
}

if ($view === 'corbeille') {
    $students = $pdo->query(
        "SELECT s.*, d.nom AS departement, d.code, p.nom AS parcours FROM students s
         JOIN departements d ON d.id=s.departement_id JOIN parcours p ON p.id=s.parcours_id
         WHERE s.statut='archive' ORDER BY s.student_id DESC"
    )->fetchAll();
}

if ($view === 'departements') {
    $departmentManagement = $pdo->query(
        'SELECT d.*, COUNT(DISTINCT p.id) AS pathway_count, COUNT(DISTINCT s.student_id) AS student_count
         FROM departements d LEFT JOIN parcours p ON p.departement_id=d.id
         LEFT JOIN students s ON s.departement_id=d.id GROUP BY d.id ORDER BY d.nom'
    )->fetchAll();
}

if ($view === 'gestion') {
    $management = [
        'pathways' => $pdo->query(
            'SELECT p.*, d.nom AS department_name FROM parcours p JOIN departements d ON d.id=p.departement_id
             ORDER BY d.nom, p.nom'
        )->fetchAll(),
        'users' => $pdo->query('SELECT id, nom, email, role FROM users ORDER BY nom')->fetchAll(),
    ];
}

if ($view === 'inscriptions') {
    $inscriptions = $pdo->query(
        'SELECT i.*, s.nom, s.prenom FROM inscriptions i JOIN students s ON s.student_id=i.student_id
         ORDER BY i.annee_academique DESC, i.id DESC'
    )->fetchAll();
    $activeStudents = $pdo->query(
        "SELECT student_id, nom, prenom FROM students WHERE statut='actif' ORDER BY nom, prenom"
    )->fetchAll();
}

include __DIR__ . '/views/_header.php';
include __DIR__ . '/views/' . $view . '.php';
include __DIR__ . '/views/_footer.php';
