<section class="panel form-panel">
    <div class="panel-title"><div><h2>Mettre l’étudiant à la corbeille</h2><p>Vous pourrez le restaurer plus tard.</p></div></div>
    <p>Le dossier de <strong><?= e($student['prenom'] . ' ' . $student['nom']) ?></strong> sera déplacé vers la corbeille
       (matricule <?= e($student['student_id']) ?>). Ses inscriptions et son matricule seront conservés.</p>
    <form method="post" action="index.php?view=supprimer&id=<?= e($student['student_id']) ?>">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="student_archive">
        <input type="hidden" name="return_view" value="supprimer"><input type="hidden" name="student_id" value="<?= e($student['student_id']) ?>">
        <button class="button danger" type="submit" onclick="return confirm('Déplacer cet étudiant vers la corbeille ?')">Mettre à la corbeille</button>
        <a class="button secondary" href="index.php?view=detail&id=<?= e($student['student_id']) ?>">Annuler</a>
    </form>
</section>
