<?php
require __DIR__ . '/db.php';
$profile = get_profile($pdo);
$activePage = 'overview';
$education = $pdo->query('SELECT qualification, institution, score_status, year_label FROM education ORDER BY sort_order')->fetchAll();
include __DIR__ . '/header.php';
?>
<main class="wrap">
  <section class="hero">
    <div>
      <p class="eyebrow">PERSONAL RESUME</p>
      <h1><?= e($profile['full_name']) ?></h1>
      <p class="intro">Computer Science student interested in software engineering and web development.</p>
      <div class="contact">
        <a href="mailto:<?= e($profile['email']) ?>"><?= e($profile['email']) ?></a>
        <span><?= e($profile['phone']) ?></span>
        <span><?= e($profile['city']) ?></span>
        <a href="<?= e($profile['github_url']) ?>">GitHub</a>
        <a href="<?= e($profile['linkedin_url']) ?>">LinkedIn</a>
      </div>
    </div>
    <button class="hero-photo" id="open-photo-large" aria-label="View profile photo">
      <img src="<?= e($profile['photo_path']) ?>" alt="<?= e($profile['full_name']) ?>"><span>Click to view photo</span>
    </button>
  </section>
  <section class="section">
    <h2>Career objective</h2>
    <p class="body-copy"><?= e($profile['objective']) ?></p>
  </section>
  <section class="section">
    <h2>Academic qualification</h2>
    <div class="table-wrap"><table><thead><tr><th>Qualification</th><th>Institution</th><th>Score / status</th><th>Year</th></tr></thead><tbody>
    <?php foreach ($education as $row): ?><tr><td><strong><?= e($row['qualification']) ?></strong></td><td><?= e($row['institution']) ?></td><td><?= e($row['score_status']) ?></td><td><?= e($row['year_label']) ?></td></tr><?php endforeach; ?>
    </tbody></table></div>
  </section>
  <section class="section"><h2>Explore my resume</h2><div class="cards">
    <a class="card" href="education.php"><span class="card-icon">01</span><h3>Education</h3><p>Academic qualifications and learning journey.</p><span class="text-link">View education &rarr;</span></a>
    <a class="card" href="projects.php"><span class="card-icon">02</span><h3>Skills &amp; projects</h3><p>Technical skills and student projects.</p><span class="text-link">View projects &rarr;</span></a>
    <a class="card" href="personal.php"><span class="card-icon">03</span><h3>Personal details</h3><p>Languages, interests, and contact information.</p><span class="text-link">View details &rarr;</span></a>
  </div></section>
</main>
<?php include __DIR__ . '/footer.php'; ?>
