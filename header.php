<?php
$profile = $profile ?? get_profile($pdo);
$activePage = $activePage ?? '';
$siteName = $profile['full_name'] ?? 'Resume';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($siteName) ?> | Resume</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="nav">
  <a class="brand" href="index.php"><?= e($siteName) ?><span>.</span></a>
  <div class="navlinks">
    <a class="<?= $activePage === 'overview' ? 'active' : '' ?>" href="index.php">Overview</a>
    <a class="<?= $activePage === 'education' ? 'active' : '' ?>" href="education.php">Education</a>
    <a class="<?= $activePage === 'projects' ? 'active' : '' ?>" href="projects.php">Skills &amp; Projects</a>
    <a class="<?= $activePage === 'personal' ? 'active' : '' ?>" href="personal.php">Personal</a>
  </div>
  <button class="avatar-button" id="open-photo" aria-label="View profile photo">
    <img class="avatar" src="<?= e($profile['photo_path'] ?? 'profile-photo.jpg') ?>" alt="<?= e($siteName) ?>">
  </button>
</nav>
