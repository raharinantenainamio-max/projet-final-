<section class="panel">
    <div class="panel-title"><div><h2>Parcours</h2><p>Au moins deux parcours sont conservés par département.</p></div></div>
    <form method="post" class="form-grid compact">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="management_save">
        <input type="hidden" name="return_view" value="gestion"><input type="hidden" name="entity" value="parcours">
        <label class="field">Nouveau parcours<input name="nom" maxlength="100" required></label>
        <label class="field">Département<select name="departement_id" required><option value="">Choisir…</option>
            <?php foreach ($departments as $department): ?><option value="<?= e($department['id']) ?>"><?= e($department['nom']) ?></option><?php endforeach; ?></select></label>
        <div class="form-actions"><button class="button primary" type="submit">Ajouter le parcours</button></div>
    </form>
    <div class="table-wrap"><table><thead><tr><th>PARCOURS</th><th>DÉPARTEMENT</th><th>MODIFIER</th><th>SUPPRIMER</th></tr></thead><tbody>
    <?php foreach ($management['pathways'] as $pathway): ?>
        <?php $formId = 'pathway-' . (int) $pathway['id']; ?>
        <tr><td><form id="<?= e($formId) ?>" method="post"></form>
                <input form="<?= e($formId) ?>" type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input form="<?= e($formId) ?>" type="hidden" name="action" value="management_save"><input form="<?= e($formId) ?>" type="hidden" name="return_view" value="gestion"><input form="<?= e($formId) ?>" type="hidden" name="entity" value="parcours"><input form="<?= e($formId) ?>" type="hidden" name="id" value="<?= e($pathway['id']) ?>">
                <input form="<?= e($formId) ?>" name="nom" value="<?= e($pathway['nom']) ?>" maxlength="100" required></td>
            <td><select form="<?= e($formId) ?>" name="departement_id" required><?php foreach ($departments as $department): ?><option value="<?= e($department['id']) ?>" <?= (int) $pathway['departement_id'] === (int) $department['id'] ? 'selected' : '' ?>><?= e($department['nom']) ?></option><?php endforeach; ?></select></td>
            <td><button form="<?= e($formId) ?>" class="button secondary small" type="submit">Enregistrer</button></td>
        <td><form method="post" onsubmit="return confirm('Supprimer ce parcours ?')">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="management_delete"><input type="hidden" name="return_view" value="gestion"><input type="hidden" name="entity" value="parcours"><input type="hidden" name="id" value="<?= e($pathway['id']) ?>">
            <button class="button danger small" type="submit">Supprimer</button></form></td></tr>
    <?php endforeach; ?>
    </tbody></table></div>
</section>
<section class="panel">
    <div class="panel-title"><div><h2>Créer un utilisateur</h2><p>Les mots de passe sont hachés avant enregistrement.</p></div></div>
    <form method="post" class="form-grid compact">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="management_save">
        <input type="hidden" name="return_view" value="gestion"><input type="hidden" name="entity" value="user">
        <label class="field">Nom<input name="nom" maxlength="100" required></label>
        <label class="field">E-mail<input type="email" name="email" maxlength="150" required></label>
        <label class="field">Rôle<select name="role"><option value="secretaire">Secrétaire</option><option value="admin">Administrateur</option></select></label>
        <label class="field">Mot de passe<input type="password" name="mot_de_passe" minlength="8" required></label>
        <div class="form-actions"><button class="button primary" type="submit">Créer l’utilisateur</button></div>
    </form>
    <div class="table-wrap"><table><thead><tr><th>NOM</th><th>E-MAIL</th><th>RÔLE</th><th>MOT DE PASSE (facultatif)</th><th>ENREGISTRER</th><th>SUPPRIMER</th></tr></thead><tbody>
    <?php foreach ($management['users'] as $account): ?>
        <?php $formId = 'user-' . (int) $account['id']; ?>
        <tr><td><form id="<?= e($formId) ?>" method="post"></form>
                <input form="<?= e($formId) ?>" type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input form="<?= e($formId) ?>" type="hidden" name="action" value="management_save"><input form="<?= e($formId) ?>" type="hidden" name="return_view" value="gestion"><input form="<?= e($formId) ?>" type="hidden" name="entity" value="user"><input form="<?= e($formId) ?>" type="hidden" name="id" value="<?= e($account['id']) ?>">
                <input form="<?= e($formId) ?>" name="nom" value="<?= e($account['nom']) ?>" required></td>
            <td><input form="<?= e($formId) ?>" type="email" name="email" value="<?= e($account['email']) ?>" required></td>
            <td><select form="<?= e($formId) ?>" name="role"><option value="admin" <?= $account['role'] === 'admin' ? 'selected' : '' ?>>Admin</option><option value="secretaire" <?= $account['role'] === 'secretaire' ? 'selected' : '' ?>>Secrétaire</option></select></td>
            <td><input form="<?= e($formId) ?>" type="password" name="mot_de_passe" minlength="8" placeholder="Conserver"></td>
            <td><button form="<?= e($formId) ?>" class="button secondary small" type="submit">Enregistrer</button></td>
        <td><form method="post" onsubmit="return confirm('Supprimer cet utilisateur ?')">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="management_delete"><input type="hidden" name="return_view" value="gestion"><input type="hidden" name="entity" value="user"><input type="hidden" name="id" value="<?= e($account['id']) ?>">
            <button class="button danger small" type="submit">Supprimer</button></form></td></tr>
    <?php endforeach; ?>
    </tbody></table></div>
</section>
