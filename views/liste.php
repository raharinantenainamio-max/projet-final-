<section class="students-heading">
    <div>
        <h2>Tous les étudiants</h2>
        <p><?= $totalStudents ?> résultat(s)<?= $search !== '' ? ' pour « ' . e($search) . ' »' : '' ?></p>
    </div>
    <div class="student-heading-actions">
        <a class="button secondary" href="views/export_etudiants.php">Exporter pour Excel (CSV)</a>
        <a class="button primary" href="index.php?view=ajouter">＋ Ajouter un étudiant</a>
    </div>
</section>

<nav class="student-tabs" aria-label="Filtres étudiants">
    <a class="active" aria-current="page" href="index.php?view=liste">Tous les actifs <span><?= $activeStudentCount ?></span></a>
    <a href="index.php?view=corbeille">Corbeille <span><?= $archivedStudentCount ?></span></a>
</nav>

<section class="panel student-list-panel">
    <div class="student-toolbar">
        <form method="get" class="student-filter-form">
            <input type="hidden" name="view" value="liste">
            <label class="sr-only" for="student-search">Rechercher un étudiant</label>
            <input id="student-search" type="search" name="q" value="<?= e($search) ?>" placeholder="Nom, matricule ou e-mail">
            <label class="sr-only" for="student-department">Département</label>
            <select id="student-department" name="departement_id">
                <option value="">Tous les départements</option>
                <?php foreach ($departments as $department): ?>
                    <option value="<?= e($department['id']) ?>" <?= $selectedDepartmentId === (int) $department['id'] ? 'selected' : '' ?>>
                        <?= e($department['nom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <label class="sr-only" for="student-pathway">Parcours</label>
            <select id="student-pathway" name="parcours_id">
                <option value="">Tous les parcours</option>
                <?php foreach ($pathways as $pathway): ?>
                    <option value="<?= e($pathway['id']) ?>" <?= $selectedPathwayId === (int) $pathway['id'] ? 'selected' : '' ?>>
                        <?= e($pathway['code'] . ' · ' . $pathway['nom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <label class="sr-only" for="student-sort">Trier les étudiants</label>
            <select id="student-sort" name="sort">
                <option value="recent" <?= $sort === 'recent' ? 'selected' : '' ?>>Plus récents</option>
                <option value="name" <?= $sort === 'name' ? 'selected' : '' ?>>Nom A–Z</option>
                <option value="matricule" <?= $sort === 'matricule' ? 'selected' : '' ?>>Matricule</option>
                <option value="matricule" <?= $sort === 'matricule' ? 'selected' : '' ?>>Matricule</option>
            </select>
            <button class="button secondary" type="submit">Filtrer</button>
        </form>
        <?php if ($user['role'] === 'admin'): ?>
            <a class="button secondary manage-students" href="index.php?view=departements">Gérer</a>
        <?php endif; ?>
    </div>

    <div class="table-wrap">
        <table class="students-table">
            <thead>
                <tr><th>ÉTUDIANT</th><th>DÉPARTEMENT</th><th>PARCOURS</th><th>STATUT</th><th>ACTION</th></tr>
            </thead>
            <tbody>
            <?php foreach ($students as $row): ?>
                <tr>
                    <td>
                        <div class="student-identity">
                            <?php if ($row['photo']): ?>
                                <img class="student-avatar" src="uploads/<?= rawurlencode($row['photo']) ?>" alt="">
                            <?php else: ?>
                                <span class="student-avatar student-avatar-placeholder" aria-hidden="true"><?= e(strtoupper(substr($row['prenom'], 0, 1))) ?></span>
                            <?php endif; ?>
                            <span>
                                <strong><?= e($row['prenom'] . ' ' . $row['nom']) ?></strong>
                                <small>Matricule <?= e($row['student_id']) ?> · <?= e($row['email']) ?></small>
                            </span>
                        </div>
                    </td>
                    <td><?= e($row['departement']) ?><small class="sub"><?= e($row['code']) ?></small></td>
                    <td><?= e($row['parcours']) ?></td>
                    <td><span class="student-status"><?= e(french_status_label($row['statut'])) ?></span></td>
                    <td class="student-actions">
                        <a class="button secondary small" href="index.php?view=detail&amp;id=<?= e($row['student_id']) ?>">Voir</a>
                        <a class="button secondary small" href="index.php?view=carte_etudiant&amp;id=<?= e($row['student_id']) ?>">Carte</a>
                        <a class="button secondary small" href="index.php?view=modifier&amp;id=<?= e($row['student_id']) ?>">Modifier</a>
                        <a class="button danger small" href="index.php?view=supprimer&amp;id=<?= e($row['student_id']) ?>">Archiver</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$students): ?><tr><td colspan="5" class="empty">Aucun étudiant trouvé pour ces critères.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="pagination">
        <?php if ($page > 1): ?><a href="index.php?<?= e(http_build_query($listQuery + ['page' => $page - 1])) ?>">← Précédent</a><?php endif; ?>
        <span>Page <?= $page ?> / <?= max(1, (int) ceil($totalStudents / $perPage)) ?> · <?= $totalStudents ?> étudiant(s)</span>
        <?php if ($page * $perPage < $totalStudents): ?><a href="index.php?<?= e(http_build_query($listQuery + ['page' => $page + 1])) ?>">Suivant →</a><?php endif; ?>
    </div>
</section>
