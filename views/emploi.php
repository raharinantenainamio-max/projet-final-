<section class="panel course-overview">
    <div class="panel-title">
        <div><h2>Vue d’ensemble</h2><p>Le planning des cours par parcours pour l’année <?= e($scheduleYear) ?>.</p></div>
    </div>
</section>
<section class="stats course-stats" aria-label="Résumé du planning">
    <article><span>Cours planifiés</span><strong><?= $courseStats['courses'] ?></strong></article>
    <article><span>Créneaux affichés</span><strong><?= $courseStats['slots'] ?></strong></article>
    <article><span>Parcours concernés</span><strong><?= $courseStats['pathways'] ?></strong></article>
    <article><span>Cours aujourd’hui</span><strong><?= $courseStats['today'] ?></strong></article>
</section>
<section class="panel">
    <div class="panel-title">
        <div><h2>Rechercher un cours</h2><p>Filtrez par parcours, année, cours, enseignant ou salle.</p></div>
    </div>
    <form method="get" class="search-form">
        <input type="hidden" name="view" value="emploi">
        <select name="parcours_id" aria-label="Filtrer par parcours">
            <option value="">Tous les parcours</option>
            <?php foreach ($pathways as $pathway): ?>
                <option value="<?= e($pathway['id']) ?>" <?= $selectedPathwayId === (int) $pathway['id'] ? 'selected' : '' ?>>
                    <?= e($pathway['code'] . ' · ' . $pathway['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <label class="sr-only" for="schedule-year">Année académique</label>
        <input id="schedule-year" name="annee_academique" value="<?= e($scheduleYear) ?>" placeholder="2026-2027" required>
        <label class="sr-only" for="course-search">Rechercher un cours</label>
        <input id="course-search" type="search" name="q" value="<?= e($searchTerm) ?>" placeholder="Cours, enseignant, salle…">
        <button class="button secondary" type="submit">Afficher</button>
    </form>
</section>

<?php if ($user['role'] === 'admin'): ?>
    <details class="panel management-disclosure">
        <summary>Gérer les cours et les créneaux</summary>
        <div class="management-disclosure-content">
    <section class="panel">
        <div class="panel-title"><div><h2>Ajouter un cours</h2><p>Associez chaque cours à un parcours et à son enseignant.</p></div></div>
        <form method="post" class="form-grid">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="action" value="course_save">
            <input type="hidden" name="return_view" value="emploi">
            <label class="field">Nom du cours<input name="nom" maxlength="120" required></label>
            <label class="field">Parcours
                <select name="parcours_id" required>
                    <option value="">Choisir…</option>
                    <?php foreach ($pathways as $pathway): ?>
                        <option value="<?= e($pathway['id']) ?>"><?= e($pathway['code'] . ' · ' . $pathway['nom']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label class="field">Enseignant<input name="enseignant" maxlength="120"></label>
            <div class="form-actions"><button class="button primary" type="submit">Ajouter le cours</button></div>
        </form>
    </section>

    <section class="panel">
        <div class="panel-title"><div><h2>Ajouter un créneau</h2><p>Les chevauchements de cours dans un parcours ou une salle sont refusés.</p></div></div>
        <?php if (!$courses): ?>
            <p class="empty">Ajoutez d’abord un cours pour pouvoir créer un créneau.</p>
        <?php else: ?>
            <form method="post" class="form-grid">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="action" value="schedule_save">
                <input type="hidden" name="return_view" value="emploi">
                <label class="field">Cours
                    <select name="cours_id" required>
                        <option value="">Choisir…</option>
                        <?php foreach ($courses as $course): ?>
                            <option value="<?= e($course['id']) ?>"><?= e($course['departement'] . ' · ' . $course['parcours'] . ' — ' . $course['nom']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label class="field">Année académique
                    <input name="annee_academique" value="<?= e($scheduleYear) ?>" placeholder="2026-2027" required>
                </label>
                <label class="field">Jour
                    <select name="jour_semaine" required>
                        <option value="">Choisir…</option>
                        <?php for ($day = 1; $day <= 6; $day++): ?>
                            <option value="<?= $day ?>"><?= e(french_weekday_label($day)) ?></option>
                        <?php endfor; ?>
                    </select>
                </label>
                <label class="field">Heure de début<input type="time" name="heure_debut" required></label>
                <label class="field">Heure de fin<input type="time" name="heure_fin" required></label>
                <label class="field">Salle<input name="salle" maxlength="100"></label>
                <div class="form-actions"><button class="button primary" type="submit">Ajouter le créneau</button></div>
            </form>
        <?php endif; ?>
    </section>

    <section class="panel">
        <div class="panel-title"><div><h2>Cours enregistrés</h2><p>Un cours appartient à un seul parcours.</p></div></div>
        <div class="table-wrap"><table><thead><tr><th>COURS</th><th>PARCOURS</th><th>ENSEIGNANT</th><th>ACTIONS</th></tr></thead><tbody>
        <?php foreach ($courses as $course): ?>
            <?php $formId = 'course-' . (int) $course['id']; ?>
            <tr>
                <td>
                    <form id="<?= e($formId) ?>" method="post"></form>
                    <input form="<?= e($formId) ?>" type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input form="<?= e($formId) ?>" type="hidden" name="action" value="course_save">
                    <input form="<?= e($formId) ?>" type="hidden" name="return_view" value="emploi">
                    <input form="<?= e($formId) ?>" type="hidden" name="id" value="<?= e($course['id']) ?>">
                    <input form="<?= e($formId) ?>" name="nom" value="<?= e($course['nom']) ?>" maxlength="120" required>
                </td>
                <td>
                    <select form="<?= e($formId) ?>" name="parcours_id" required>
                        <?php foreach ($pathways as $pathway): ?>
                            <option value="<?= e($pathway['id']) ?>" <?= (int) $course['parcours_id'] === (int) $pathway['id'] ? 'selected' : '' ?>>
                                <?= e($pathway['code'] . ' · ' . $pathway['nom']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </td>
                <td><input form="<?= e($formId) ?>" name="enseignant" value="<?= e($course['enseignant']) ?>" maxlength="120"></td>
                <td class="actions">
                    <button form="<?= e($formId) ?>" class="button secondary small" type="submit">Enregistrer</button>
                    <form method="post" onsubmit="return confirm('Supprimer ce cours ?')">
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="action" value="course_delete">
                        <input type="hidden" name="return_view" value="emploi">
                        <input type="hidden" name="id" value="<?= e($course['id']) ?>">
                        <button class="button danger small" type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$courses): ?><tr><td colspan="4" class="empty">Aucun cours enregistré. Ajoutez un cours ci-dessus.</td></tr><?php endif; ?>
        </tbody></table></div>
    </section>
        </div>
    </details>
<?php endif; ?>

<section class="panel">
    <div class="panel-title">
        <div><h2>Cours et emploi du temps</h2><p><?= $selectedPathwayId === null ? 'Tous les parcours' : 'Parcours sélectionné' ?> · <?= e($scheduleYear) ?></p></div>
    </div>
    <div class="table-wrap"><table><thead><tr><th>JOUR</th><th>HORAIRES</th><th>COURS</th><th>DÉPARTEMENT / PARCOURS</th><th>ENSEIGNANT</th><th>SALLE</th><th>DÉTAILS</th><?php if ($user['role'] === 'admin'): ?><th>ACTIONS</th><?php endif; ?></tr></thead><tbody>
    <?php foreach ($schedules as $schedule): ?>
        <tr>
            <td><?= e(french_weekday_label((int) $schedule['jour_semaine'])) ?></td>
            <td><?= e(substr($schedule['heure_debut'], 0, 5) . ' – ' . substr($schedule['heure_fin'], 0, 5)) ?></td>
            <td><?= e($schedule['cours']) ?></td>
            <td><?= e($schedule['departement'] . ' · ' . $schedule['parcours']) ?></td>
            <td><?= e($schedule['enseignant'] ?: '—') ?></td>
            <td><?= e($schedule['salle'] ?: '—') ?></td>
            <td><a class="button secondary small course-detail-link" href="index.php?view=cours_detail&amp;id=<?= e($schedule['course_id']) ?>">Voir les détails</a></td>
            <?php if ($user['role'] === 'admin'): ?>
                <td>
                    <form method="post" onsubmit="return confirm('Supprimer ce créneau ?')">
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="action" value="schedule_delete">
                        <input type="hidden" name="return_view" value="emploi">
                        <input type="hidden" name="annee_academique" value="<?= e($scheduleYear) ?>">
                        <input type="hidden" name="id" value="<?= e($schedule['id']) ?>">
                        <button class="button danger small" type="submit">Supprimer</button>
                    </form>
                </td>
            <?php endif; ?>
        </tr>
    <?php endforeach; ?>
    <?php if (!$schedules): ?><tr><td colspan="<?= $user['role'] === 'admin' ? 8 : 7 ?>" class="empty">Aucun créneau enregistré pour cette année et ce filtre.</td></tr><?php endif; ?>
    </tbody></table></div>
</section>
