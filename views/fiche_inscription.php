<div class="print-actions no-print">
    <a class="button secondary" href="index.php?view=inscriptions">Retour aux inscriptions</a>
    <button class="button primary" type="button" onclick="window.print()">Imprimer / Enregistrer en PDF</button>
</div>
<article class="print-sheet">
    <header class="print-sheet-header">
        <div class="print-brand"><span class="brand-mark">C</span><span>Campus<small>GESTION ÉTUDIANTE</small></span></div>
        <div class="print-document-title">
            <p>ANNÉE ACADÉMIQUE <?= e($fiche['annee_academique']) ?></p>
            <h2>Fiche d’inscription</h2>
            <span><?= e(french_status_label($fiche['type'])) ?> · <?= e(french_status_label($fiche['statut'])) ?></span>
        </div>
    </header>

    <section class="print-student-heading">
        <?php if ($fiche['photo']): ?>
            <img class="student-photo" src="uploads/<?= rawurlencode($fiche['photo']) ?>" alt="Photo de <?= e($fiche['prenom']) ?>">
        <?php endif; ?>
        <div>
            <span class="muted">MATRICULE</span>
            <strong><?= e($fiche['student_id']) ?></strong>
            <h3><?= e($fiche['prenom'] . ' ' . $fiche['nom']) ?></h3>
        </div>
    </section>

    <section class="print-section">
        <h3>Informations de l’étudiant</h3>
        <dl class="print-details">
            <div><dt>Nom</dt><dd><?= e($fiche['nom']) ?></dd></div>
            <div><dt>Prénom</dt><dd><?= e($fiche['prenom']) ?></dd></div>
            <div><dt>Date de naissance</dt><dd><?= $fiche['date_naissance'] ? e(date('d/m/Y', strtotime($fiche['date_naissance']))) : 'Non renseignée' ?></dd></div>
            <div><dt>Sexe</dt><dd><?= $fiche['sexe'] === 'M' ? 'Masculin' : 'Féminin' ?></dd></div>
            <div><dt>E-mail</dt><dd><?= e($fiche['email']) ?></dd></div>
            <div><dt>Téléphone</dt><dd><?= e($fiche['telephone'] ?: '—') ?></dd></div>
        </dl>
    </section>

    <section class="print-section">
        <h3>Informations académiques</h3>
        <dl class="print-details">
            <div><dt>Département</dt><dd><?= e($fiche['departement']) ?> (<?= e($fiche['code']) ?>)</dd></div>
            <div><dt>Parcours</dt><dd><?= e($fiche['parcours']) ?></dd></div>
            <div><dt>Année académique</dt><dd><?= e($fiche['annee_academique']) ?></dd></div>
            <div><dt>Date de validation</dt><dd><?= e(date('d/m/Y H:i', strtotime($fiche['created_at']))) ?></dd></div>
        </dl>
    </section>

    <p class="print-confirmation">Cette fiche confirme l’enregistrement de l’inscription pour l’année académique indiquée.</p>
    <footer class="print-signatures">
        <div><span>Signature de l’étudiant</span><i></i></div>
        <div><span>Cachet et signature de l’administration</span><i></i></div>
    </footer>
</article>
