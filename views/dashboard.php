<section class="welcome">
    <div><span class="muted">ANNÉE ACADÉMIQUE <?= e(date('Y') . '-' . (date('Y') + 1)) ?></span>
        <h2>Bienvenue, <?= e($user['nom']) ?></h2><p>Voici le résumé de la gestion des inscriptions.</p></div>
    <a class="button light" href="index.php?view=ajouter">＋ Ajouter un étudiant</a>
</section>
<section class="stats">
    <article><span>Étudiants actifs</span><strong><?= $stats['students'] ?></strong></article>
    <article><span>Départements</span><strong><?= $stats['departments'] ?></strong></article>
    <article><span>Parcours</span><strong><?= $stats['pathways'] ?></strong></article>
    <article><span>Cours</span><strong><?= $stats['courses'] ?></strong></article>
    <article><span>Inscriptions ce mois</span><strong><?= $stats['enrollments'] ?></strong></article>
</section>
<section class="dashboard-columns">
    <article class="panel">
        <div class="panel-title"><div><h2>Répartition par département</h2><p>Effectifs étudiants actifs</p></div></div>
        <?php foreach ($distribution as $item): ?>
            <?php $percent = $stats['students'] > 0 ? (int) round(100 * $item['total'] / $stats['students']) : 0; ?>
            <div class="bar-row"><div><span><?= e($item['nom']) ?></span><strong><?= (int) $item['total'] ?></strong></div>
                <div class="bar"><span style="width:<?= $percent ?>%"></span></div></div>
        <?php endforeach; ?>
    </article>
    <article class="panel">
        <div class="panel-title"><div><h2>Répartition par parcours</h2><p>Effectifs par programme</p></div></div>
        <?php foreach ($pathwayDistribution as $item): ?>
            <?php $percent = $stats['students'] > 0 ? (int) round(100 * $item['total'] / $stats['students']) : 0; ?>
            <div class="bar-row"><div><span><?= e($item['code'] . ' · ' . $item['nom']) ?></span><strong><?= (int) $item['total'] ?></strong></div>
                <div class="bar"><span style="width:<?= $percent ?>%"></span></div></div>
        <?php endforeach; ?>
    </article>
</section>
<section class="panel">
    <div class="panel-title"><div><h2>Courbe des effectifs par département</h2><p>Nombre d’étudiants actifs</p></div></div>
    <?php
    $departmentChartLeft = 58;
    $departmentChartRight = 690;
    $departmentChartTop = 24;
    $departmentChartBottom = 205;
    $departmentChartMax = max(1, (int) max(array_column($departmentCurve, 'total')));
    $departmentChartCount = count($departmentCurve);
    $departmentChartPoints = [];
    foreach ($departmentCurve as $index => $department) {
        $x = $departmentChartCount === 1
            ? ($departmentChartLeft + $departmentChartRight) / 2
            : $departmentChartLeft + $index * ($departmentChartRight - $departmentChartLeft) / ($departmentChartCount - 1);
        $y = $departmentChartBottom - (int) $department['total'] / $departmentChartMax
            * ($departmentChartBottom - $departmentChartTop);
        $departmentChartPoints[] = [
            'x' => number_format($x, 1, '.', ''),
            'y' => number_format($y, 1, '.', ''),
            'name' => $department['nom'],
            'total' => (int) $department['total'],
        ];
    }
    ?>
    <div class="trend-chart-wrap">
        <svg class="trend-chart" viewBox="0 0 720 250" role="img" aria-labelledby="department-chart-title department-chart-description">
            <title id="department-chart-title">Effectifs actifs par département</title>
            <desc id="department-chart-description">Courbe du nombre d’étudiants actifs dans chaque département.</desc>
            <line class="trend-grid" x1="<?= $departmentChartLeft ?>" y1="<?= $departmentChartTop ?>" x2="<?= $departmentChartRight ?>" y2="<?= $departmentChartTop ?>"></line>
            <line class="trend-grid" x1="<?= $departmentChartLeft ?>" y1="<?= ($departmentChartTop + $departmentChartBottom) / 2 ?>" x2="<?= $departmentChartRight ?>" y2="<?= ($departmentChartTop + $departmentChartBottom) / 2 ?>"></line>
            <line class="trend-grid" x1="<?= $departmentChartLeft ?>" y1="<?= $departmentChartBottom ?>" x2="<?= $departmentChartRight ?>" y2="<?= $departmentChartBottom ?>"></line>
            <text class="trend-axis-label" x="<?= $departmentChartLeft - 12 ?>" y="<?= $departmentChartTop + 4 ?>" text-anchor="end"><?= $departmentChartMax ?></text>
            <text class="trend-axis-label" x="<?= $departmentChartLeft - 12 ?>" y="<?= ($departmentChartTop + $departmentChartBottom) / 2 + 4 ?>" text-anchor="end"><?= (int) ceil($departmentChartMax / 2) ?></text>
            <text class="trend-axis-label" x="<?= $departmentChartLeft - 12 ?>" y="<?= $departmentChartBottom + 4 ?>" text-anchor="end">0</text>
            <?php if (count($departmentChartPoints) > 1): ?>
                <polyline class="trend-line" points="<?php foreach ($departmentChartPoints as $point): ?><?= e($point['x'] . ',' . $point['y']) ?> <?php endforeach; ?>"></polyline>
            <?php endif; ?>
            <?php foreach ($departmentChartPoints as $point): ?>
                <circle class="trend-point" cx="<?= e($point['x']) ?>" cy="<?= e($point['y']) ?>" r="5">
                    <title><?= e($point['name']) ?> : <?= $point['total'] ?> étudiant(s)</title>
                </circle>
                <text class="trend-value" x="<?= e($point['x']) ?>" y="<?= e((string) ((float) $point['y'] - 11)) ?>" text-anchor="middle"><?= $point['total'] ?></text>
                <text class="trend-year" x="<?= e($point['x']) ?>" y="<?= $departmentChartBottom + 24 ?>" text-anchor="middle"><?= e($point['name']) ?></text>
            <?php endforeach; ?>
        </svg>
    </div>
</section>
<section class="panel">
    <div class="panel-title"><div><h2>Évolution des inscriptions</h2><p>Nombre d’inscriptions par année académique</p></div></div>
    <?php if (!$enrollmentTrend): ?>
        <p class="empty">Aucune inscription enregistrée pour le moment.</p>
    <?php else: ?>
        <?php
        $chartLeft = 58;
        $chartRight = 690;
        $chartTop = 24;
        $chartBottom = 205;
        $chartMax = max(1, (int) max(array_column($enrollmentTrend, 'total')));
        $chartCount = count($enrollmentTrend);
        $chartPoints = [];
        foreach ($enrollmentTrend as $index => $year) {
            $x = $chartCount === 1
                ? ($chartLeft + $chartRight) / 2
                : $chartLeft + $index * ($chartRight - $chartLeft) / ($chartCount - 1);
            $y = $chartBottom - (int) $year['total'] / $chartMax * ($chartBottom - $chartTop);
            $chartPoints[] = [
                'x' => number_format($x, 1, '.', ''),
                'y' => number_format($y, 1, '.', ''),
                'year' => $year['annee_academique'],
                'total' => (int) $year['total'],
            ];
        }
        ?>
        <div class="trend-chart-wrap">
            <svg class="trend-chart" viewBox="0 0 720 250" role="img" aria-labelledby="enrollment-chart-title enrollment-chart-description">
                <title id="enrollment-chart-title">Inscriptions par année académique</title>
                <desc id="enrollment-chart-description">Courbe du nombre d’inscriptions enregistrées pour chaque année académique.</desc>
                <line class="trend-grid" x1="<?= $chartLeft ?>" y1="<?= $chartTop ?>" x2="<?= $chartRight ?>" y2="<?= $chartTop ?>"></line>
                <line class="trend-grid" x1="<?= $chartLeft ?>" y1="<?= ($chartTop + $chartBottom) / 2 ?>" x2="<?= $chartRight ?>" y2="<?= ($chartTop + $chartBottom) / 2 ?>"></line>
                <line class="trend-grid" x1="<?= $chartLeft ?>" y1="<?= $chartBottom ?>" x2="<?= $chartRight ?>" y2="<?= $chartBottom ?>"></line>
                <text class="trend-axis-label" x="<?= $chartLeft - 12 ?>" y="<?= $chartTop + 4 ?>" text-anchor="end"><?= $chartMax ?></text>
                <text class="trend-axis-label" x="<?= $chartLeft - 12 ?>" y="<?= ($chartTop + $chartBottom) / 2 + 4 ?>" text-anchor="end"><?= (int) ceil($chartMax / 2) ?></text>
                <text class="trend-axis-label" x="<?= $chartLeft - 12 ?>" y="<?= $chartBottom + 4 ?>" text-anchor="end">0</text>
                <?php if (count($chartPoints) > 1): ?>
                    <polyline class="trend-line" points="<?php foreach ($chartPoints as $point): ?><?= e($point['x'] . ',' . $point['y']) ?> <?php endforeach; ?>"></polyline>
                <?php endif; ?>
                <?php foreach ($chartPoints as $point): ?>
                    <circle class="trend-point" cx="<?= e($point['x']) ?>" cy="<?= e($point['y']) ?>" r="5">
                        <title><?= e($point['year']) ?> : <?= $point['total'] ?> inscription(s)</title>
                    </circle>
                    <text class="trend-value" x="<?= e($point['x']) ?>" y="<?= e((string) ((float) $point['y'] - 11)) ?>" text-anchor="middle"><?= $point['total'] ?></text>
                    <text class="trend-year" x="<?= e($point['x']) ?>" y="<?= $chartBottom + 24 ?>" text-anchor="middle"><?= e($point['year']) ?></text>
                <?php endforeach; ?>
            </svg>
        </div>
        <?php if ($chartCount < 2): ?><p class="trend-note">La courbe évoluera avec l’ajout d’inscriptions pour d’autres années académiques.</p><?php endif; ?>
    <?php endif; ?>
</section>
<section class="panel">
    <div class="panel-title"><div><h2>Historique récent des inscriptions</h2><p>Les dernières inscriptions enregistrées</p></div>
        <a class="text-link" href="index.php?view=inscriptions">Tout l’historique →</a></div>
    <div class="table-wrap"><table><thead><tr><th>ÉTUDIANT</th><th>MATRICULE</th><th>ANNÉE</th><th>TYPE</th><th>STATUT</th><th>DATE</th></tr></thead><tbody>
    <?php foreach ($latestEnrollments as $enrollment): ?>
        <tr>
            <td><a class="text-link" href="index.php?view=detail&id=<?= e($enrollment['student_id']) ?>"><?= e($enrollment['prenom'] . ' ' . $enrollment['nom']) ?></a></td>
            <td><?= e($enrollment['student_id']) ?></td>
            <td><?= e($enrollment['annee_academique']) ?></td>
            <td><?= e(french_status_label($enrollment['type'])) ?></td>
            <td><?= e(french_status_label($enrollment['statut'])) ?></td>
            <td><?= e(date('d/m/Y H:i', strtotime($enrollment['created_at']))) ?></td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$latestEnrollments): ?><tr><td colspan="6" class="empty">Aucune inscription enregistrée.</td></tr><?php endif; ?>
    </tbody></table></div>
</section>
<section class="panel">
    <div class="panel-title"><div><h2>Derniers étudiants enregistrés</h2><p>Les dossiers les plus récents</p></div>
        <a class="text-link" href="index.php?view=liste">Voir la liste →</a></div>
    <div class="table-wrap"><table><thead><tr><th>MATRICULE</th><th>NOM COMPLET</th><th>E-MAIL</th><th></th></tr></thead><tbody>
    <?php foreach ($latest as $row): ?>
        <tr><td><?= e($row['student_id']) ?></td><td><?= e($row['prenom'] . ' ' . $row['nom']) ?></td>
            <td><?= e($row['email']) ?></td><td><a class="text-link" href="index.php?view=detail&id=<?= e($row['student_id']) ?>">Détail</a></td></tr>
    <?php endforeach; ?>
    <?php if (!$latest): ?><tr><td colspan="4" class="empty">Aucun étudiant enregistré.</td></tr><?php endif; ?>
    </tbody></table></div>
</section>
