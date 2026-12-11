<section class="panel">
    <div class="panel-title"><div><h2>Nouveau département</h2><p>Un département doit avoir au moins deux parcours.</p></div></div>
    <form method="post" class="form-grid">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="management_save">
        <input type="hidden" name="return_view" value="departements"><input type="hidden" name="entity" value="departement">
        <label class="field">Nom<input name="nom" maxlength="100" required></label>
        <label class="field">Code<input name="code" maxlength="10" required></label>
        <label class="field">Préfixe<input type="number" name="prefixe" min="10" max="99" required></label>
        <label class="field">Premier parcours<input name="parcours_1" maxlength="100" required></label>
        <label class="field">Deuxième parcours<input name="parcours_2" maxlength="100" required></label>
        <div class="form-actions"><button class="button primary" type="submit">Créer avec deux parcours</button></div>
    </form>
</section>
<section class="panel">
    <div class="panel-title"><div><h2>Départements</h2><p>Les suppressions restent refusées si des étudiants ou parcours les utilisent.</p></div>
        <a class="button secondary" href="views/export_database.php">Exporter la base SQL</a></div>
    <div class="table-wrap"><table><thead><tr><th>NOM / CODE</th><th>PRÉFIXE</th><th>PARCOURS</th><th>ÉTUDIANTS</th><th>MODIFIER</th><th>SUPPRIMER</th></tr></thead><tbody>
    <?php foreach ($departmentManagement as $department): ?>
        <?php $formId = 'department-' . (int) $department['id']; ?>
        <tr><td><form id="<?= e($formId) ?>" method="post"></form>
                <input form="<?= e($formId) ?>" type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input form="<?= e($formId) ?>" type="hidden" name="action" value="management_save"><input form="<?= e($formId) ?>" type="hidden" name="return_view" value="departements"><input form="<?= e($formId) ?>" type="hidden" name="entity" value="departement"><input form="<?= e($formId) ?>" type="hidden" name="id" value="<?= e($department['id']) ?>">
                <input form="<?= e($formId) ?>" name="nom" value="<?= e($department['nom']) ?>" maxlength="100" required><input form="<?= e($formId) ?>" name="code" value="<?= e($department['code']) ?>" maxlength="10" required></td>
            <td><input form="<?= e($formId) ?>" type="number" name="prefixe" min="10" max="99" value="<?= e($department['prefixe']) ?>" required></td>
            <td><?= (int) $department['pathway_count'] ?></td><td><?= (int) $department['student_count'] ?></td>
            <td><button form="<?= e($formId) ?>" class="button secondary small" type="submit">Enregistrer</button></td>
        <td><form method="post" onsubmit="return confirm('Supprimer ce département ? Les clés étrangères bloqueront la suppression s’il est utilisé.')">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="management_delete"><input type="hidden" name="return_view" value="departements"><input type="hidden" name="entity" value="departement"><input type="hidden" name="id" value="<?= e($department['id']) ?>">
            <button class="button danger small" type="submit">Supprimer</button></form></td></tr>
    <?php endforeach; ?>
    </tbody></table></div>
</section>
