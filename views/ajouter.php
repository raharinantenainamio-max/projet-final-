<section class="panel form-panel">
    <div class="panel-title"><div><h2>Nouveau dossier étudiant</h2><p>Le matricule est généré automatiquement.</p></div></div>
    <form method="post" enctype="multipart/form-data" action="index.php?view=ajouter" class="form-grid">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="action" value="student_create">
        <input type="hidden" name="return_view" value="ajouter">
        <label class="field">Nom<input name="nom" maxlength="100" required></label>
        <label class="field">Prénom<input name="prenom" maxlength="100" required></label>
        <label class="field">Date de naissance (facultative)<input type="date" name="date_naissance"></label>
        <label class="field">Sexe<select name="sexe" required><option value="">Choisir…</option><option value="M">Masculin</option><option value="F">Féminin</option></select></label>
        <label class="field">E-mail<input type="email" name="email" maxlength="150" required></label>
        <label class="field">Téléphone<input type="tel" name="telephone" maxlength="20"></label>
        <label class="field">Département<select name="departement_id" required><option value="">Choisir…</option>
            <?php foreach ($departments as $department): ?><option value="<?= e($department['id']) ?>"><?= e($department['nom']) ?></option><?php endforeach; ?>
        </select></label>
        <label class="field">Parcours<select name="parcours_id" required><option value="">Choisir…</option>
            <?php foreach ($pathways as $pathway): ?><option value="<?= e($pathway['id']) ?>" data-department="<?= e($pathway['departement_id']) ?>"><?= e($pathway['code'] . ' · ' . $pathway['nom']) ?></option><?php endforeach; ?>
        </select></label>
        <label class="field full">Photo (JPG, PNG ou WEBP, 2 MB maximum)<input type="file" name="photo" accept="image/jpeg,image/png,image/webp"></label>
        <div class="form-actions"><button class="button primary" type="submit">Enregistrer l’étudiant</button></div>
    </form>
</section>
