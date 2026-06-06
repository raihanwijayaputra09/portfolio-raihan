<?php
require_once __DIR__ . '/app/bootstrap.php';

$data = homepage_data();
$profile = $data['profile'];
$typingPhrases = $data['typingPhrases'];
$skills = $data['skills'];
$hobbies = $data['hobbies'];
$education = $data['education'];
$projects = $data['projects'];
$achievements = $data['achievements'];
$socialLinks = $data['socialLinks'];
$musicTracks = $data['musicTracks'];
$terminalLines = $data['terminalLines'];
$heroStats = $data['heroStats'];

$fullName = $profile['full_name'] ?? 'Raihan Wijayaputra';
$nameParts = preg_split('/\s+/', trim($fullName)) ?: ['Raihan', 'Wijayaputra'];
$firstName = strtoupper(array_shift($nameParts) ?: 'Raihan');
$lastName = strtoupper(implode(' ', $nameParts) ?: 'Wijayaputra');
$lastSplit = strlen($lastName) > 5 ? [substr($lastName, 0, -5), substr($lastName, -5)] : [$lastName, ''];

$pageTitle = $fullName . ' - Portfolio';
$metaDescription = 'Portfolio personal ' . $fullName . ' dengan project, skill, pendidikan, prestasi, dan kontak.';
require APP_PATH . '/includes/public-head.php';
require APP_PATH . '/includes/public-nav.php';
?>

<?php if (!$data['dbReady']): ?>
  <div class="db-warning">
    Database belum terhubung. Website tetap tampil memakai fallback data.
    Import <strong>database/schema.sql</strong> lalu <strong>database/seed.sql</strong> ke MySQL untuk mengaktifkan admin dan konten dinamis.
  </div>
<?php endif; ?>

<section id="hero">
  <div class="hero-grid-bg"></div>
  <div class="hero-content">
    <div class="hero-eyebrow"><?= e($profile['eyebrow'] ?? '> /home/raihan') ?></div>
    <h1 class="hero-name">
      <span class="glitch" data-text="<?= e($firstName) ?>"><?= e($firstName) ?></span><br>
      <?= e($lastSplit[0]) ?><span style="color:var(--punk)"><?= e($lastSplit[1]) ?></span>
    </h1>
    <div class="hero-tagline">
      <span class="t1">CODE</span> . <span class="t2">PUNK</span> . <span class="t3">FUTSAL</span>
    </div>
    <div class="hero-typing" id="typingText"></div>
    <div class="hero-cta">
      <a href="#portfolio" class="btn btn-primary">./view_projects.sh</a>
      <a href="#contact" class="btn btn-ghost">./contact.sh</a>
      <a href="<?= e(app_url('admin/login.php')) ?>" class="btn btn-ghost">./admin.sh</a>
    </div>
  </div>
  <div class="hero-deco">RW</div>
  <div class="hero-stats">
    <div class="stat-item">
      <div class="stat-num" id="projCount">0</div>
      <div class="stat-label">Projects</div>
    </div>
    <div class="stat-item">
      <div class="stat-num" id="achCount">0</div>
      <div class="stat-label">Awards</div>
    </div>
    <div class="stat-item">
      <div class="stat-num" id="yearCount">0</div>
      <div class="stat-label">Years Coding</div>
    </div>
  </div>
</section>

<section id="about">
  <div class="about-grid">
    <div>
      <div class="section-label">About Me</div>
      <h2 class="section-title">WHO<br>AM I?</h2>
      <p class="about-bio">
        <span class="highlight"><?= e($fullName) ?></span> -
        <?= e($profile['about'] ?? '') ?>
      </p>
      <?php if (!empty($profile['about_extra'])): ?>
        <p class="about-bio"><?= e($profile['about_extra']) ?></p>
      <?php endif; ?>
      <div class="about-tags">
        <?php foreach ($skills as $index => $skill): ?>
          <span class="tag <?= $index < 3 ? 'acid' : ($index === 5 ? 'punk' : '') ?>">
            <?= e($skill['name']) ?>
          </span>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="about-hobbies">
      <?php foreach ($hobbies as $hobby): ?>
        <div class="hobby-card reveal <?= e(accent_class($hobby['accent'] ?? 'acid')) ?>">
          <div class="hobby-icon"><?= e(strtoupper((string) ($hobby['icon'] ?? 'RW'))) ?></div>
          <div class="hobby-title"><?= e($hobby['title']) ?></div>
          <div class="hobby-desc"><?= e($hobby['description']) ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section id="education">
  <div class="section-label">Education</div>
  <h2 class="section-title">LEARNING<br>PATH</h2>
  <div class="edu-timeline" id="eduTimeline">
    <?php foreach ($education as $item): ?>
      <div class="edu-item reveal">
        <div class="edu-dot"></div>
        <div class="edu-year"><?= e(education_year_label($item)) ?></div>
        <div class="edu-school"><?= e($item['institution_name']) ?></div>
        <div class="edu-major">
          <?= e($item['level']) ?>
          <?php if (!empty($item['major'])): ?>
            . <?= e($item['major']) ?>
          <?php endif; ?>
        </div>
        <?php if (!empty($item['description'])): ?>
          <div class="edu-desc"><?= e($item['description']) ?></div>
        <?php endif; ?>
        <span class="edu-badge"><?= !empty($item['is_current']) ? 'Active' : 'Completed' ?></span>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<section id="portfolio">
  <div class="section-label">Work</div>
  <h2 class="section-title">SELECTED<br>PROJECTS</h2>
  <div class="portfolio-filter" id="filterBtns">
    <button type="button" class="filter-btn active" data-filter="all">All</button>
    <?php foreach (array_unique(array_map(static fn($p) => (string) ($p['category'] ?? 'web'), $projects)) as $category): ?>
      <button type="button" class="filter-btn" data-filter="<?= e($category) ?>"><?= e($category) ?></button>
    <?php endforeach; ?>
  </div>
  <div class="portfolio-grid" id="portfolioGrid">
    <?php foreach ($projects as $index => $project): ?>
      <article class="project-card reveal" data-category="<?= e($project['category'] ?? 'web') ?>">
        <span class="project-num">
          <?= e(str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT)) ?>_<?= e(strtoupper((string) ($project['category'] ?? 'web'))) ?>
        </span>
        <h3 class="project-title"><?= e($project['title']) ?></h3>
        <p class="project-desc"><?= e($project['description']) ?></p>
        <div class="project-stack">
          <?php foreach (split_stack($project['tech_stack'] ?? '') as $tech): ?>
            <span class="stack-badge"><?= e($tech) ?></span>
          <?php endforeach; ?>
        </div>
        <div class="project-links">
          <a href="<?= e(app_url('project-detail.php?slug=' . urlencode((string) $project['slug']))) ?>" class="project-link">View Project</a>
          <?php if (!empty($project['github_url']) && $project['github_url'] !== '#'): ?>
            <a href="<?= e($project['github_url']) ?>" class="project-link" target="_blank" rel="noopener">GitHub</a>
          <?php endif; ?>
          <?php if (!empty($project['demo_url']) && $project['demo_url'] !== '#'): ?>
            <a href="<?= e($project['demo_url']) ?>" class="project-link" target="_blank" rel="noopener">Demo</a>
          <?php endif; ?>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<section id="achievements">
  <div class="section-label">Recognition</div>
  <h2 class="section-title">ACHIEVE<br>MENTS</h2>
  <div class="achievements-grid" id="achGrid">
    <?php foreach ($achievements as $achievement): ?>
      <article class="ach-card reveal" data-year="<?= e($achievement['year'] ?? '') ?>">
        <div class="ach-icon"><?= e(category_icon($achievement['category'] ?? '')) ?></div>
        <div class="ach-year"><?= e($achievement['year'] ?? '') ?></div>
        <h3 class="ach-title"><?= e($achievement['title']) ?></h3>
        <p class="ach-desc"><?= e($achievement['description']) ?></p>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<section id="music">
  <div class="section-label">Playlist</div>
  <div class="music-wrapper">
    <div class="music-text">
      <h2 class="section-title">PUNK<br>IS NOT<br>DEAD</h2>
      <p class="music-desc">
        Playlist visual untuk vibe coding: punk, post-punk, dan energi mentah yang cocok buat debugging session.
      </p>
      <div class="vinyl" id="vinyl"></div>
    </div>
    <div>
      <div class="now-playing">// NOW PLAYING</div>
      <div class="track-name" id="trackName"><?= e($musicTracks[0]['name'] ?? 'Holiday') ?></div>
      <div class="track-artist" id="trackArtist"><?= e(($musicTracks[0]['artist'] ?? 'Green Day') . ' - ' . ($musicTracks[0]['album'] ?? 'Punk Classics')) ?></div>
      <div class="progress-bar">
        <div class="progress-fill" id="progressFill"></div>
      </div>
      <div class="player-btns">
        <button type="button" class="ctrl-btn" id="prevBtn">PREV</button>
        <button type="button" class="ctrl-btn play" id="playBtn">PLAY</button>
        <button type="button" class="ctrl-btn" id="nextBtn">NEXT</button>
        <span class="time-label" id="timeLabel">0:00 / <?= e($musicTracks[0]['duration'] ?? '3:52') ?></span>
      </div>
      <div class="playlist" id="playlist"></div>
    </div>
  </div>
</section>

<section id="contact">
  <div class="contact-wrapper">
    <div>
      <div class="section-label">Contact</div>
      <h2 class="contact-bigtext">LET'S<br><span>CONNECT</span><br>IRL.</h2>
      <p class="contact-sub">
        Mau ngobrol soal project, kolaborasi, portfolio, cyber security, atau musik punk? Kirim pesan lewat form ini.
      </p>

      <div class="social-links">
        <?php foreach ($socialLinks as $link): ?>
          <?php $isMail = str_starts_with((string) $link['url'], 'mailto:'); ?>
          <a href="<?= e($link['url']) ?>" class="social-link" <?= $isMail ? '' : 'target="_blank" rel="noopener"' ?>>
            <span><?= e($link['platform']) ?></span>
            <span class="social-platform"><?= e($link['label']) ?> -></span>
          </a>
        <?php endforeach; ?>
      </div>
    </div>

    <div>
      <div class="terminal-box">
        <div class="terminal-header">
          <div class="terminal-dot" style="background:#ff5f56"></div>
          <div class="terminal-dot" style="background:#ffbd2e"></div>
          <div class="terminal-dot" style="background:#27c93f"></div>
          <span style="margin-left:8px">raihan@porto:~</span>
        </div>
        <div class="terminal-body" id="terminalBody">
          <?php foreach ($terminalLines as $line): ?>
            <?php if (($line['line_type'] ?? '') === 'blank'): ?>
              <span class="t-line">&nbsp;</span>
            <?php elseif (($line['line_type'] ?? '') === 'command'): ?>
              <span class="t-line"><span class="t-prompt">raihan@porto:~$ </span><span class="t-cmd"><?= e($line['content']) ?></span></span>
            <?php elseif (($line['line_type'] ?? '') === 'success'): ?>
              <span class="t-line t-success"><?= e($line['content']) ?></span>
            <?php else: ?>
              <span class="t-line t-out"><?= e($line['content']) ?></span>
            <?php endif; ?>
          <?php endforeach; ?>
          <span class="t-line">&nbsp;</span>
          <span class="t-line"><span class="t-prompt">raihan@porto:~$ </span><span class="t-cursor"></span></span>
        </div>
      </div>

      <form class="contact-form" action="<?= e(app_url('contact-submit.php')) ?>" method="post" novalidate>
        <?= csrf_field() ?>
        <div class="hp-field">
          <label for="website">Website</label>
          <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
        </div>

        <?php if ($message = flash('success')): ?>
          <div class="alert success"><?= e($message) ?></div>
        <?php endif; ?>
        <?php if ($message = flash('error')): ?>
          <div class="alert error"><?= e($message) ?></div>
        <?php endif; ?>

        <div class="form-row">
          <label for="name">Nama</label>
          <input class="form-control" type="text" id="name" name="name" maxlength="100" value="<?= e(old('name')) ?>" required>
        </div>
        <div class="form-row">
          <label for="email">Email</label>
          <input class="form-control" type="email" id="email" name="email" maxlength="150" value="<?= e(old('email')) ?>" required>
        </div>
        <div class="form-row">
          <label for="subject">Subjek</label>
          <input class="form-control" type="text" id="subject" name="subject" maxlength="180" value="<?= e(old('subject')) ?>" required>
        </div>
        <div class="form-row">
          <label for="message">Pesan</label>
          <textarea class="form-control" id="message" name="message" rows="5" maxlength="2000" required><?= e(old('message')) ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">SEND_MESSAGE</button>
      </form>
      <?php clear_old(); ?>
    </div>
  </div>
</section>

<script>
window.PORTFOLIO_DATA = {
  phrases: <?= json_encode($typingPhrases, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>,
  tracks: <?= json_encode($musicTracks, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>,
  stats: <?= json_encode($heroStats, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>
};
</script>
<script src="<?= e(asset_url('js/app.js')) ?>"></script>
<?php require APP_PATH . '/includes/public-footer.php'; ?>
