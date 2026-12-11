<section class="panel form-panel">
    <div class="panel-title"><div><h2>Inscrire / réinscrire un étudiant</h2><p>Le même matricule est conservé d’une année à l’autre.</p></div></div>
    <form method="post" class="form-grid">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="enrollment_save">
        <input type="hidden" name="return_view" value="inscriptions">
        <label class="field">Étudiant<select name="student_id" required><option value="">Choisir…</option>
            <?php foreach ($activeStudents as $activeStudent): ?><option value="<?= e($activeStudent['student_id']) ?>" <?= (string) ($_GET['student_id'] ?? '') === (string) $activeStudent['student_id'] ? 'selected' : '' ?>><?= e($activeStudent['prenom'] . ' ' . $activeStudent['nom'] . ' · ' . $activeStudent['student_id']) ?></option><?php endforeach; ?>
        </select></label>
        <label class="field">Année académique<input name="annee_academique" value="<?= e(date('Y') . '-' . (date('Y') + 1)) ?>" placeholder="2026-2027" required></label>
        <label class="field">Statut<select name="statut"><option value="en_attente">En attente</option><option value="validee">Validée</option><option value="refusee">Refusée</option></select></label>
        <div class="form-actions"><button class="button primary" type="submit">Enregistrer</button></div>
    </form>
</section>
<section class="panel">
    <div class="panel-title"><div><h2>Historique des inscriptions</h2><p>Une inscription par étudiant et par année</p></div></div>
    <div class="table-wrap"><table><thead><tr><th>ÉTUDIANT</th><th>MATRICULE</th><th>ANNÉE</th><th>TYPE</th><th>STATUT</th><th>FICHE</th><th>MODIFIER LE STATUT</th></tr></thead><tbody>
    <?php foreach ($inscriptions as $enrollment): ?>
        <tr><td><?= e($enrollment['prenom'] . ' ' . $enrollment['nom']) ?></td><td><?= e($enrollment['student_id']) ?></td>
            <td><?= e($enrollment['annee_academique']) ?></td><td><?= e(french_status_label($enrollment['type'])) ?></td><td><?= e(french_status_label($enrollment['statut'])) ?></td>
            <td><?php if ($enrollment['statut'] === 'validee'): ?><a class="button secondary small" href="index.php?view=fiche_inscription&id=<?= e($enrollment['id']) ?>">Imprimer</a><?php else: ?>—<?php endif; ?></td>
            <td><form method="post" class="inline-form"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="action" value="enrollment_status"><input type="hidden" name="return_view" value="inscriptions"><input type="hidden" name="id" value="<?= e($enrollment['id']) ?>">
                <select name="statut"><option value="en_attente" <?= $enrollment['statut'] === 'en_attente' ? 'selected' : '' ?>>En attente</option><option value="validee" <?= $enrollment['statut'] === 'validee' ? 'selected' : '' ?>>Validée</option><option value="refusee" <?= $enrollment['statut'] === 'refusee' ? 'selected' : '' ?>>Refusée</option></select>
                <button class="button secondary small" type="submit">Mettre à jour</button></form></td></tr>
    <?php endforeach; ?>
    <?php if (!$inscriptions): ?><tr><td colspan="7" class="empty">Aucune inscription.</td></tr><?php endif; ?>
    </tbody></table></div>
</section>
