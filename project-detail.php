<?php
require_once __DIR__ . '/app/bootstrap.php';

$slug = trim((string) ($_GET['slug'] ?? ''));
$project = $slug !== '' ? project_by_slug($slug) : null;

if (!$project) {
    http_response_code(404);
    $pageTitle = 'Project tidak ditemukan - Raihan Wijayaputra';
    $metaDescription = 'Project yang diminta tidak ditemukan.';
} else {
    $pageTitle = $project['title'] . ' - Raihan Wijayaputra';
    $metaDescription = $project['description'];
}

$profile = homepage_profile();
require APP_PATH . '/includes/public-head.php';
require APP_PATH . '/includes/public-nav.php';
?>

<main id="main-content">
<section class="page-hero">
  <div class="hero-grid-bg"></div>
  <div class="hero-content">
    <div class="hero-eyebrow">&gt; /projects/<?= e($slug ?: 'not-found') ?></div>
    <h1 class="hero-name">
      <?php if ($project): ?>
        <span class="glitch" data-text="PROJECT">PROJECT</span><br>
        <?= e(strtoupper($project['title'])) ?>
      <?php else: ?>
        <span class="glitch" data-text="404">404</span><br>
        NOT FOUND
      <?php endif; ?>
    </h1>
    <div class="hero-cta">
      <a href="<?= e(app_url('index.php#portfolio')) ?>" class="btn btn-primary">BACK_TO_PROJECTS</a>
    </div>
  </div>
</section>

<?php if ($project): ?>
  <section>
    <div class="project-detail-grid">
      <article class="project-detail-card">
        <div class="section-label">Overview</div>
        <h2 class="section-title"><?= e($project['title']) ?></h2>
        <p class="about-bio"><?= nl2br(e($project['description'])) ?></p>
        <div class="project-stack">
          <?php foreach (split_stack($project['tech_stack'] ?? '') as $tech): ?>
            <span class="stack-badge"><?= e($tech) ?></span>
          <?php endforeach; ?>
        </div>
        <div class="project-links">
          <?php if (!empty($project['github_url']) && $project['github_url'] !== '#'): ?>
            <a href="<?= e($project['github_url']) ?>" class="project-link" target="_blank" rel="noopener">GitHub</a>
          <?php endif; ?>
          <?php if (!empty($project['demo_url']) && $project['demo_url'] !== '#'): ?>
            <a href="<?= e($project['demo_url']) ?>" class="project-link" target="_blank" rel="noopener">Live Demo</a>
          <?php endif; ?>
        </div>
      </article>
      <aside class="project-detail-card">
        <div class="section-label">Meta</div>
        <div class="detail-meta">
          <div><strong>Category</strong><?= e($project['category'] ?? '-') ?></div>
          <div><strong>Status</strong><?= e($project['status'] ?? '-') ?></div>
          <div><strong>Slug</strong><?= e($project['slug'] ?? '-') ?></div>
          <div><strong>Updated</strong><?= e($project['updated_at'] ?? '-') ?></div>
        </div>
      </aside>
    </div>
  </section>
<?php else: ?>
  <section>
    <p class="about-bio">Project tidak ditemukan atau belum dipublikasikan.</p>
  </section>
<?php endif; ?>
</main>

<script src="<?= e(asset_url('js/app.js')) ?>"></script>
<?php require APP_PATH . '/includes/public-footer.php'; ?>
