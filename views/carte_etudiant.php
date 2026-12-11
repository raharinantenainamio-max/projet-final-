<div class="print-actions no-print">
    <a class="button secondary" href="index.php?view=detail&amp;id=<?= e($student['student_id']) ?>">Retour au dossier</a>
    <button class="button primary" type="button" onclick="window.print()">Imprimer la carte</button>
</div>

<article class="student-id-card" aria-label="Carte étudiant">
    <header class="student-id-card-header">
        <span class="student-id-card-brand-mark">C</span>
        <div>
            <strong>CAMPUS</strong>
            <small>CARTE D’ÉTUDIANT</small>
        </div>
        <span class="student-id-card-status"><?= e(french_status_label($student['statut'])) ?></span>
    </header>

    <div class="student-id-card-body">
        <?php if ($student['photo']): ?>
            <img src="uploads/<?= rawurlencode($student['photo']) ?>" alt="Photo de <?= e($student['prenom'] . ' ' . $student['nom']) ?>">
        <?php else: ?>
            <div class="student-id-card-placeholder" aria-hidden="true"><?= e(strtoupper(substr($student['prenom'], 0, 1) . substr($student['nom'], 0, 1))) ?></div>
        <?php endif; ?>
        <div class="student-id-card-info">
            <small>MATRICULE</small>
            <strong class="student-id-card-matricule"><?= e($student['student_id']) ?></strong>
            <h2><?= e($student['prenom'] . ' ' . $student['nom']) ?></h2>
            <p><span>Département</span><?= e($student['departement']) ?></p>
            <p><span>Parcours</span><?= e($student['parcours']) ?></p>
        </div>
    </div>

    <footer class="student-id-card-footer">
        <span><?= e($student['code']) ?></span>
        <span>Année <?= e($currentAcademicYear) ?></span>
        <span class="student-id-card-sign">Signature</span>
    </footer>
</article>
