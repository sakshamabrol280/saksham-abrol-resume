<?php
require __DIR__ . '/db.php';
$profile = get_profile($pdo);
$activePage = 'personal';
include __DIR__ . '/header.php';
?>
<main class="wrap subpage">
  <p class="eyebrow">04 · ABOUT ME</p><h1>Personal details</h1><p class="intro">A little more about me.</p>
  <section class="section"><div class="table-wrap"><table><tbody>
    <tr><th>Date of birth</th><td><?= e($profile['date_of_birth']) ?></td></tr>
    <tr><th>Gender</th><td><?= e($profile['gender']) ?></td></tr>
    <tr><th>Hometown / origin</th><td><?= e($profile['hometown']) ?></td></tr>
    <tr><th>Nationality</th><td><?= e($profile['nationality']) ?></td></tr>
    <tr><th>Languages known</th><td><?= e($profile['languages']) ?></td></tr>
    <tr><th>Hobbies &amp; interests</th><td><?= e($profile['hobbies']) ?></td></tr>
  </tbody></table></div></section>
  <section class="section"><h2>Contact</h2><div class="contact contact-page"><a href="mailto:<?= e($profile['email']) ?>"><?= e($profile['email']) ?></a><span><?= e($profile['phone']) ?></span><span><?= e($profile['address']) ?></span></div></section>
  <div class="pager"><a class="button secondary" href="projects.php">&larr; Skills &amp; projects</a><a class="button" href="index.php">Back to overview &rarr;</a></div>
</main>
<?php include __DIR__ . '/footer.php'; ?>
