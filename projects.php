<?php
require __DIR__ . '/db.php';
$profile = get_profile($pdo);
$activePage = 'projects';
$skills = $pdo->query('SELECT category, skill_list FROM skills ORDER BY sort_order')->fetchAll();
$projects = $pdo->query('SELECT title, technologies, bullet_one, bullet_two FROM projects ORDER BY sort_order')->fetchAll();
$activities = $pdo->query('SELECT activity_name, details FROM activities ORDER BY sort_order')->fetchAll();
include __DIR__ . '/header.php';
?>
<main class="wrap subpage">
  <p class="eyebrow">03 · WHAT I DO</p><h1>Skills &amp; projects</h1><p class="intro">Tools I use and things I have built.</p>
  <section class="section"><h2>Technical skills</h2><div class="skill-grid">
    <?php foreach ($skills as $skill): ?><div class="skill"><b><?= e($skill['category']) ?></b><span><?= e($skill['skill_list']) ?></span></div><?php endforeach; ?>
  </div></section>
  <section class="section"><h2>Projects</h2><div class="project-list">
    <?php foreach ($projects as $i => $project): ?><article class="project"><span class="project-no"><?= sprintf('%02d', $i + 1) ?></span><div><h3><?= e($project['title']) ?></h3><p class="tech"><?= e($project['technologies']) ?></p><ul><li><?= e($project['bullet_one']) ?></li><li><?= e($project['bullet_two']) ?></li></ul></div></article><?php endforeach; ?>
  </div></section>
  <section class="section"><h2>Co-curricular and extra-curricular activities</h2><ul class="activity-list">
    <?php foreach ($activities as $activity): ?><li><strong><?= e($activity['activity_name']) ?>:</strong> <?= e($activity['details']) ?></li><?php endforeach; ?>
  </ul></section>
  <div class="pager"><a class="button secondary" href="education.php">&larr; Education</a><a class="button" href="personal.php">Personal details &rarr;</a></div>
</main>
<?php include __DIR__ . '/footer.php'; ?>
