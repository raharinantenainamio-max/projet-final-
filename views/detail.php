<section class="panel">
    <div class="panel-title"><div><h2><?= e($student['prenom'] . ' ' . $student['nom']) ?></h2><p>Matricule <?= e($student['student_id']) ?></p></div>
        <div class="actions"><a class="button secondary" href="index.php?view=carte_etudiant&id=<?= e($student['student_id']) ?>">Carte étudiant</a>
            <a class="button secondary" href="index.php?view=modifier&id=<?= e($student['student_id']) ?>">Modifier</a>
            <a class="button secondary" href="index.php?view=liste">Retour</a></div></div>
    <?php if ($student['photo']): ?><img class="student-photo" src="uploads/<?= rawurlencode($student['photo']) ?>" alt="Photo de <?= e($student['prenom']) ?>"><?php endif; ?>
    <dl class="details">
        <div><dt>Nom</dt><dd><?= e($student['nom']) ?></dd></div><div><dt>Prénom</dt><dd><?= e($student['prenom']) ?></dd></div>
        <div><dt>Date de naissance</dt><dd><?= e($student['date_naissance'] ?: 'Non renseignée') ?></dd></div><div><dt>Sexe</dt><dd><?= e($student['sexe']) ?></dd></div>
        <div><dt>E-mail</dt><dd><?= e($student['email']) ?></dd></div><div><dt>Téléphone</dt><dd><?= e($student['telephone'] ?: '—') ?></dd></div>
        <div><dt>Département</dt><dd><?= e($student['departement']) ?> (<?= e($student['code']) ?>)</dd></div>
        <div><dt>Parcours</dt><dd><?= e($student['parcours']) ?></dd></div><div><dt>Statut</dt><dd><?= e(french_status_label($student['statut'])) ?></dd></div>
    </dl>
</section>
<section class="panel">
    <div class="panel-title">
        <div><h2>Emploi du temps</h2><p><?= e($student['parcours']) ?> · Année <?= e($currentAcademicYear) ?></p></div>
        <a class="text-link" href="index.php?view=emploi&parcours_id=<?= e($student['parcours_id']) ?>"><?= $user['role'] === 'admin' ? 'Gérer les cours et horaires →' : 'Voir le planning →' ?></a>
    </div>
    <div class="table-wrap"><table><thead><tr><th>JOUR</th><th>HORAIRES</th><th>COURS</th><th>ENSEIGNANT</th><th>SALLE</th></tr></thead><tbody>
    <?php foreach ($studentSchedule as $schedule): ?>
        <tr>
            <td><?= e(french_weekday_label((int) $schedule['jour_semaine'])) ?></td>
            <td><?= e(substr($schedule['heure_debut'], 0, 5) . ' – ' . substr($schedule['heure_fin'], 0, 5)) ?></td>
            <td><?= e($schedule['cours']) ?></td>
            <td><?= e($schedule['enseignant'] ?: '—') ?></td>
            <td><?= e($schedule['salle'] ?: '—') ?></td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$studentSchedule): ?><tr><td colspan="5" class="empty">Aucun cours ou horaire enregistré pour ce parcours cette année.</td></tr><?php endif; ?>
    </tbody></table></div>
</section>
<section class="panel">
    <div class="panel-title"><div><h2>Historique des inscriptions</h2><p>Réinscription annuelle, sans nouveau matricule</p></div>
        <?php if ($student['statut'] === 'actif'): ?><a class="button primary" href="index.php?view=inscriptions&student_id=<?= e($student['student_id']) ?>">Réinscrire</a><?php endif; ?>
    </div>
    <div class="table-wrap"><table><thead><tr><th>ANNÉE</th><th>TYPE</th><th>STATUT</th><th>DATE</th><th>FICHE</th></tr></thead><tbody>
    <?php foreach ($inscriptions as $enrollment): ?>
        <tr>
            <td><?= e($enrollment['annee_academique']) ?></td>
            <td><?= e(french_status_label($enrollment['type'])) ?></td>
            <td><?= e(french_status_label($enrollment['statut'])) ?></td>
            <td><?= e($enrollment['created_at']) ?></td>
            <td><?php if ($enrollment['statut'] === 'validee'): ?><a class="button secondary small" href="index.php?view=fiche_inscription&id=<?= e($enrollment['id']) ?>">Imprimer</a><?php else: ?>—<?php endif; ?></td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$inscriptions): ?><tr><td colspan="5" class="empty">Pas encore d’inscription enregistrée.</td></tr><?php endif; ?>
    </tbody></table></div>
</section>
