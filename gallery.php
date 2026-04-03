<?php
$galleryDir = __DIR__ . "/assets/images/gallery";
$galleryFiles = [];
$allowedExt = ["jpg", "jpeg", "png", "webp", "gif"];

if (is_dir($galleryDir)) {
  $allFiles = scandir($galleryDir);
  foreach ($allFiles as $file) {
    if ($file === "." || $file === "..") {
      continue;
    }
    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    if (in_array($ext, $allowedExt, true)) {
      $galleryFiles[] = $file;
    }
  }
}
?>
<?php include "includes/header.php"; ?>
<main>
  <section class="page-banner" style="background-image: linear-gradient(120deg, rgba(7,39,79,.78), rgba(46,125,50,.66)), url('assets/images/banner3.png');">
    <div class="container page-banner__content" data-aos="fade-up">
      <h1>Gallery</h1>
      <p>Discover our fleet quality, destination rides, and travel highlights through real gallery snapshots from Diu and Gujarat routes.</p>
    </div>
  </section>

  <section class="section section-theme section-theme--blue">
    <div class="container">
      <div class="section-head" data-aos="fade-up">
        <h2>Fleet & Ride Moments</h2>
        <p>These visuals represent our maintained vehicles, customer journey comfort, and premium ride experience delivered consistently across local and outstation travel plans.</p>
      </div>
      <div class="grid grid-4 gallery-home gallery-page-grid">
        <?php if (!empty($galleryFiles)): ?>
          <?php foreach ($galleryFiles as $idx => $file): ?>
            <?php $imgSrc = "assets/images/gallery/" . rawurlencode($file); ?>
            <article class="gallery-card" data-gallery-item data-index="<?= $idx; ?>">
              <img src="<?= $imgSrc; ?>" alt="Gallery image <?= $idx + 1; ?>">
            </article>
          <?php endforeach; ?>
        <?php else: ?>
          <p>No gallery images found in assets/images/gallery.</p>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <div class="lightbox" id="galleryLightbox" aria-hidden="true">
    <button class="lightbox__close" type="button" aria-label="Close preview">&times;</button>
    <button class="lightbox__nav lightbox__nav--prev" type="button" aria-label="Previous image">&#10094;</button>
    <img class="lightbox__image" src="" alt="Gallery preview">
    <button class="lightbox__nav lightbox__nav--next" type="button" aria-label="Next image">&#10095;</button>
  </div>
</main>
<?php include "includes/footer.php"; ?>
