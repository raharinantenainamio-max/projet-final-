<section class="panel course-detail-panel">
    <div class="panel-title">
        <div>
            <p><a class="text-link" href="index.php?view=emploi">← Retour aux cours</a></p>
            <h2><?= e($courseDetail['nom']) ?></h2>
            <p><?= e($courseDetail['departement'] . ' · ' . $courseDetail['parcours']) ?></p>
        </div>
    </div>
    <dl class="details">
        <div><dt>Enseignant</dt><dd><?= e($courseDetail['enseignant'] ?: 'À confirmer') ?></dd></div>
        <div><dt>Parcours</dt><dd><?= e($courseDetail['parcours']) ?></dd></div>
        <div><dt>Département</dt><dd><?= e($courseDetail['departement']) ?></dd></div>
        <div><dt>Créneaux enregistrés</dt><dd><?= count($courseDetailSchedules) ?></dd></div>
    </dl>
</section>
<section class="panel">
    <div class="panel-title"><div><h2>Emploi du temps</h2><p>Horaires enregistrés pour ce cours.</p></div></div>
    <div class="table-wrap"><table>
        <thead><tr><th>ANNÉE</th><th>JOUR</th><th>HORAIRES</th><th>SALLE</th></tr></thead>
        <tbody>
        <?php foreach ($courseDetailSchedules as $schedule): ?>
            <tr>
                <td><?= e($schedule['annee_academique']) ?></td>
                <td><?= e(french_weekday_label((int) $schedule['jour_semaine'])) ?></td>
                <td><?= e(substr($schedule['heure_debut'], 0, 5) . ' – ' . substr($schedule['heure_fin'], 0, 5)) ?></td>
                <td><?= e($schedule['salle'] ?: '—') ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$courseDetailSchedules): ?><tr><td colspan="4" class="empty">Aucun créneau enregistré pour ce cours.</td></tr><?php endif; ?>
        </tbody>
    </table></div>
</section>
