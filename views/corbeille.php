<section class="panel">
    <div class="panel-title"><div><h2>Étudiants dans la corbeille</h2><p>Les dossiers et historiques sont conservés. Vous pouvez restaurer un étudiant.</p></div></div>
    <div class="table-wrap"><table><thead><tr><th>MATRICULE</th><th>ÉTUDIANT</th><th>DÉPARTEMENT</th><th>PARCOURS</th><th>ACTIONS</th></tr></thead><tbody>
    <?php foreach ($students as $row): ?>
        <tr>
            <td><?= e($row['student_id']) ?></td>
            <td><a class="text-link" href="index.php?view=detail&id=<?= e($row['student_id']) ?>"><?= e($row['prenom'] . ' ' . $row['nom']) ?></a><small class="sub"><?= e($row['email']) ?></small></td>
            <td><?= e($row['departement']) ?></td>
            <td><?= e($row['parcours']) ?></td>
            <td>
                <form method="post" onsubmit="return confirm('Restaurer cet étudiant ?')">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="student_restore">
                    <input type="hidden" name="return_view" value="corbeille">
                    <input type="hidden" name="student_id" value="<?= e($row['student_id']) ?>">
                    <button class="button primary small" type="submit">Restaurer</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$students): ?><tr><td colspan="5" class="empty">La corbeille est vide.</td></tr><?php endif; ?>
    </tbody></table></div>
</section>
