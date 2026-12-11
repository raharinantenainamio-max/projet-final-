<section class="panel form-panel">
    <div class="panel-title"><div><h2>Modifier le dossier</h2><p>Le matricule et le département restent inchangés.</p></div></div>
    <form method="post" enctype="multipart/form-data" action="index.php?view=modifier&id=<?= e($student['student_id']) ?>" class="form-grid">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="student_update">
        <input type="hidden" name="return_view" value="modifier"><input type="hidden" name="student_id" value="<?= e($student['student_id']) ?>">
        <label class="field">Matricule<input value="<?= e($student['student_id']) ?>" disabled></label>
        <label class="field">Nom<input name="nom" maxlength="100" value="<?= e($student['nom']) ?>" required></label>
        <label class="field">Prénom<input name="prenom" maxlength="100" value="<?= e($student['prenom']) ?>" required></label>
        <label class="field">Date de naissance (facultative)<input type="date" name="date_naissance" value="<?= e($student['date_naissance']) ?>"></label>
        <label class="field">Sexe<select name="sexe" required><option value="M" <?= $student['sexe'] === 'M' ? 'selected' : '' ?>>Masculin</option><option value="F" <?= $student['sexe'] === 'F' ? 'selected' : '' ?>>Féminin</option></select></label>
        <label class="field">E-mail<input type="email" name="email" maxlength="150" value="<?= e($student['email']) ?>" required></label>
        <label class="field">Téléphone<input type="tel" name="telephone" maxlength="20" value="<?= e($student['telephone']) ?>"></label>
        <label class="field">Département<input value="<?= e($student['departement']) ?>" disabled></label>
        <input type="hidden" name="departement_id" value="<?= e($student['departement_id']) ?>">
        <label class="field">Parcours<select name="parcours_id" required><option value="">Choisir…</option>
            <?php foreach ($pathways as $pathway): if ((int) $pathway['departement_id'] !== (int) $student['departement_id']) continue; ?>
                <option value="<?= e($pathway['id']) ?>" <?= (int) $student['parcours_id'] === (int) $pathway['id'] ? 'selected' : '' ?>><?= e($pathway['nom']) ?></option>
            <?php endforeach; ?></select></label>
        <label class="field full">Remplacer la photo (JPG, PNG ou WEBP, 2 MB maximum)<input type="file" name="photo" accept="image/jpeg,image/png,image/webp"></label>
        <div class="form-actions"><button class="button primary" type="submit">Enregistrer les modifications</button></div>
    </form>
</section>
