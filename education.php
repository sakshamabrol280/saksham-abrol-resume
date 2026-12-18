<?php
require __DIR__ . '/db.php';
$profile = get_profile($pdo);
$activePage = 'education';
$rows = $pdo->query('SELECT qualification, institution, score_status, year_label FROM education ORDER BY sort_order')->fetchAll();
include __DIR__ . '/header.php';
?>
<main class="wrap subpage">
  <p class="eyebrow">02 · BACKGROUND</p><h1>Education</h1><p class="intro">Academic qualifications and learning journey.</p>
  <section class="section"><div class="table-wrap"><table><thead><tr><th>Qualification</th><th>Institution</th><th>Score / status</th><th>Year</th></tr></thead><tbody>
    <?php foreach ($rows as $row): ?><tr><td><strong><?= e($row['qualification']) ?></strong></td><td><?= e($row['institution']) ?></td><td><?= e($row['score_status']) ?></td><td><?= e($row['year_label']) ?></td></tr><?php endforeach; ?>
  </tbody></table></div></section>
  <div class="pager"><a class="button secondary" href="index.php">&larr; Overview</a><a class="button" href="projects.php">Skills &amp; projects &rarr;</a></div>
</main>
<?php include __DIR__ . '/footer.php'; ?>
