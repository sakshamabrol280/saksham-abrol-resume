<footer><?= e($siteName) ?> <span>RESUME</span></footer>
<div class="lightbox" id="photo-lightbox" aria-hidden="true">
  <button class="close" id="close-photo" aria-label="Close">&times;</button>
  <img src="<?= e($profile['photo_path'] ?? 'profile-photo.jpg') ?>" alt="<?= e($siteName) ?>">
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="app.js"></script>
</body>
</html>
