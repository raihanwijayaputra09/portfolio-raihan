<?php
require_once __DIR__ . '/app/bootstrap.php';

$data = homepage_data();
$profile = $data['profile'];
$typingPhrases = $data['typingPhrases'];
$skills = $data['skills'];
$hobbies = $data['hobbies'];
$education = $data['education'];
$experiences = $data['experiences'];
$projects = $data['projects'];
$achievements = $data['achievements'];
$socialLinks = $data['socialLinks'];
$musicTracks = $data['musicTracks'];
$terminalLines = $data['terminalLines'];
$heroStats = $data['heroStats'];
$musicSectionTitle = (string) ($data['musicSectionTitle'] ?? "MUSIC\nIS NOT\nDEAD");

$fullName = $profile['full_name'] ?? 'Raihan Wijayaputra';
$nameParts = preg_split('/\s+/', trim($fullName)) ?: ['Raihan', 'Wijayaputra'];
$firstName = strtoupper(array_shift($nameParts) ?: 'Raihan');
$lastName = strtoupper(implode(' ', $nameParts) ?: 'Wijayaputra');
$lastSplit = strlen($lastName) > 5 ? [substr($lastName, 0, -5), substr($lastName, -5)] : [$lastName, ''];

$technicalSkills = [];
$personalSkills = [];
$languageSkills = [];
foreach ($skills as $skill) {
    $category = (string) ($skill['category'] ?? '');
    if (in_array($category, ['Personal', 'Soft Skill'], true)) {
        $personalSkills[] = $skill;
    } elseif ($category === 'Language' || str_starts_with((string) ($skill['name'] ?? ''), 'Bahasa ')) {
        $languageSkills[] = $skill;
    } else {
        $technicalSkills[] = $skill;
    }
}
$aboutTags = array_slice($technicalSkills, 0, 13);

$pageTitle = $fullName . ' - Portfolio';
$metaDescription = 'Portfolio personal ' . $fullName . ' — mahasiswa S1 Rekayasa Perangkat Lunak UPI dan aspiring fullstack web developer dengan pengalaman PHP native, MySQL, Linux, serta organisasi.';
require APP_PATH . '/includes/public-head.php';
require APP_PATH . '/includes/public-nav.php';
?>
<main id="main-content">
<?php if (!$data['dbReady']): ?>
  <div class="db-warning">
    Database belum terhubung. Website tetap tampil memakai fallback data.
    Import <strong>database/schema.sql</strong> lalu <strong>database/seed.sql</strong> ke MySQL untuk mengaktifkan admin dan konten dinamis.
  </div>
<?php endif; ?>

<section id="hero">
  <div class="hero-grid-bg"></div>
  <div class="hero-content">
    <div class="hero-eyebrow"><?= e($profile['eyebrow'] ?? '> /home/raihan — Aspiring Fullstack Web Developer') ?></div>
    <h1 class="hero-name">
      <span class="glitch" data-text="<?= e($firstName) ?>"><?= e($firstName) ?></span><br>
      <?= e($lastSplit[0]) ?><span style="color:var(--punk)"><?= e($lastSplit[1]) ?></span>
    </h1>
    <div class="hero-tagline">
      <span class="t1">CODE</span> &middot; <span class="t2">MUSIC</span> &middot; <span class="t3">PRESENT</span>
    </div>
    <div class="hero-typing" id="typingText"></div>
    <div class="hero-cta">
      <a href="#portfolio" class="btn btn-primary">./view_projects.sh</a>
      <a href="#contact" class="btn btn-ghost">./contact.sh</a>
    </div>
  </div>
  <div class="hero-deco" aria-hidden="true">RW</div>
  <div class="hero-stats">
    <div class="stat-item">
      <div class="stat-num" id="projCount">0</div>
      <div class="stat-label">Projects</div>
    </div>
    <div class="stat-item">
      <div class="stat-num" id="actCount">0</div>
      <div class="stat-label">Activities</div>
    </div>
    <div class="stat-item">
      <div class="stat-num" id="memberCount">0</div>
      <div class="stat-label">Org Members</div>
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
        <span class="highlight"><?= e($fullName) ?></span> &mdash;
        <?= e($profile['about'] ?? '') ?>
      </p>
      <?php if (!empty($profile['about_extra'])): ?>
        <p class="about-bio"><?= e($profile['about_extra']) ?></p>
      <?php endif; ?>
      <div class="about-tags">
        <?php foreach ($aboutTags as $index => $skill): ?>
          <span class="tag <?= $index < 3 ? 'acid' : ($index === 6 ? 'punk' : '') ?>">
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

<section id="skills">
  <div class="section-label">Skills</div>
  <h2 class="section-title">TOOLS &amp;<br>CAPABILITIES</h2>
  <div class="skills-grid">
    <div class="skill-group reveal">
      <div class="skill-group-title">Technical Skills</div>
      <ul class="skill-list">
        <?php foreach ($technicalSkills as $skill): ?>
          <li class="skill-item">
            <span class="skill-name"><?= e($skill['name']) ?></span>
            <span class="skill-meta">
              <?= e($skill['category'] ?? '') ?>
              <?php if (!empty($skill['proficiency'])): ?>
                &middot; <?= e($skill['proficiency']) ?>
              <?php endif; ?>
            </span>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div class="skill-group reveal">
      <div class="skill-group-title">Personal Skills</div>
      <div class="skill-tags">
        <?php foreach ($personalSkills as $skill): ?>
          <span class="tag"><?= e($skill['name']) ?></span>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="skill-group reveal">
      <div class="skill-group-title">Languages</div>
      <ul class="skill-list">
        <?php foreach ($languageSkills as $skill): ?>
          <li class="skill-item">
            <span class="skill-name"><?= e($skill['name']) ?></span>
            <span class="skill-meta"><?= e($skill['proficiency'] ?? '') ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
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
            &middot; <?= e($item['major']) ?>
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

<section id="experience">
  <div class="section-label">Experience</div>
  <h2 class="section-title">TECHNICAL &amp;<br>ORGANIZATION</h2>
  <div class="experience-grid">
    <?php foreach ($experiences as $experience): ?>
      <article class="exp-card reveal">
        <div class="exp-top">
          <span class="exp-category"><?= e($experience['category'] ?? 'Pengalaman') ?></span>
          <?php if (!empty($experience['period'])): ?>
            <span class="exp-period"><?= e($experience['period']) ?></span>
          <?php endif; ?>
        </div>
        <h3 class="exp-title"><?= e($experience['title']) ?></h3>
        <?php if (!empty($experience['organization'])): ?>
          <div class="exp-org"><?= e($experience['organization']) ?></div>
        <?php endif; ?>
        <?php $bullets = split_lines($experience['description'] ?? ''); ?>
        <?php if ($bullets): ?>
          <ul class="exp-list">
            <?php foreach ($bullets as $bullet): ?>
              <li><?= e($bullet) ?></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<section id="portfolio">
  <div class="section-label">Work</div>
  <h2 class="section-title">SELECTED<br>PROJECTS</h2>
  <div class="portfolio-filter" id="filterBtns">
    <button type="button" class="filter-btn active" data-filter="all">All</button>
    <?php foreach (array_unique(array_map(static fn($p) => (string) ($p['category'] ?? 'web'), $projects)) as $category): ?>
      <?php if ($category !== ''): ?>
        <button type="button" class="filter-btn" data-filter="<?= e($category) ?>"><?= e(ucfirst($category)) ?></button>
      <?php endif; ?>
    <?php endforeach; ?>
  </div>
  <div class="portfolio-grid" id="portfolioGrid">
    <?php foreach ($projects as $index => $project): ?>
      <article class="project-card reveal" data-category="<?= e($project['category'] ?? 'web') ?>">
        <span class="project-num">
          <?= e(str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT)) ?>_<?= e(strtoupper((string) ($project['category'] ?? 'web'))) ?>
        </span>
        <h3 class="project-title"><?= e($project['title']) ?></h3>
        <p class="project-desc"><?= nl2br(e($project['description'] ?? '')) ?></p>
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
            <a href="<?= e($project['demo_url']) ?>" class="project-link" target="_blank" rel="noopener">Live Demo</a>
          <?php endif; ?>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<section id="achievements">
  <div class="section-label">Activities &amp; Competitions</div>
  <h2 class="section-title">ACTIVITIES<br>&amp; EVENTS</h2>
  <div class="achievements-grid" id="achGrid">
    <?php foreach ($achievements as $achievement): ?>
      <article class="ach-card reveal" data-year="<?= e($achievement['year'] ?? '') ?>">
        <div class="ach-icon"><?= e(category_icon($achievement['category'] ?? '')) ?></div>
        <div class="ach-year">
          <?= e($achievement['organizer'] ?? '') ?><?php if (!empty($achievement['year'])): ?> &middot; <?= e($achievement['year']) ?><?php endif; ?>
        </div>
        <h3 class="ach-title"><?= e($achievement['title']) ?></h3>
        <p class="ach-desc"><?= e($achievement['description'] ?? '') ?></p>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<section id="music">
  <div class="section-label">Playlist</div>
  <div class="music-wrapper">
    <div class="music-text">
      <h2 class="section-title"><?= nl2br(e($musicSectionTitle)) ?></h2>
      <p class="music-desc">
        Bermusik adalah bagian dari keseharian Raihan &mdash; pernah tergabung dalam grup musik sebagai gitaris dan menciptakan dua lagu saat SMA. Playlist ini dapat diputar langsung: lagu dengan link YouTube atau file audio yang diunggah lewat admin akan diputar di player ini.
      </p>
      <div class="vinyl" id="vinyl" aria-hidden="true"></div>
    </div>
    <div>
      <div class="now-playing">// NOW PLAYING</div>
      <div class="track-name" id="trackName"><?= e($musicTracks[0]['name'] ?? 'Holiday') ?></div>
      <div class="track-artist" id="trackArtist"><?= e(trim(($musicTracks[0]['artist'] ?? 'Green Day') . (!empty($musicTracks[0]['album']) ? ' - ' . $musicTracks[0]['album'] : ''))) ?></div>
      <a class="track-external" id="trackExternal" target="_blank" rel="noopener" hidden>Open track -&gt;</a>
      <div class="media-embed" id="mediaEmbed" hidden>
        <div class="yt-player" id="ytPlayer"></div>
      </div>
      <div class="player-status" id="playerStatus" role="status" aria-live="polite" hidden></div>
      <audio id="audioPlayer" preload="metadata" hidden></audio>
      <div class="progress-bar" id="progressBar" role="slider" tabindex="0" aria-label="Posisi lagu" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
        <div class="progress-fill" id="progressFill"></div>
      </div>
      <div class="player-btns">
        <button type="button" class="ctrl-btn" id="prevBtn" aria-label="Lagu sebelumnya">PREV</button>
        <button type="button" class="ctrl-btn play" id="playBtn" aria-label="Putar lagu">PLAY</button>
        <button type="button" class="ctrl-btn" id="nextBtn" aria-label="Lagu berikutnya">NEXT</button>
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
      <h2 class="contact-bigtext">LET'S<br><span>CONNECT</span></h2>
      <p class="contact-sub">
        Mau ngobrol soal project, kolaborasi, pengembangan web, presentasi, atau musik? Kirim pesan lewat form ini atau hubungi langsung melalui kontak di bawah.
      </p>
      <div class="contact-meta">
        <span><strong>LOC</strong> <?= e($profile['location'] ?? 'Garut, Jawa Barat') ?></span>
        <?php if (!empty($profile['phone'])): ?>
          <span><strong>TEL</strong> <?= e($profile['phone']) ?></span>
        <?php endif; ?>
        <?php if (!empty($profile['email'])): ?>
          <span><strong>MAIL</strong> <?= e($profile['email']) ?></span>
        <?php endif; ?>
      </div>

      <div class="social-links">
        <?php foreach ($socialLinks as $link): ?>
          <?php $isMail = str_starts_with((string) $link['url'], 'mailto:'); ?>
          <a href="<?= e($link['url']) ?>" class="social-link" <?= $isMail ? '' : 'target="_blank" rel="noopener"' ?>>
            <span><?= e($link['platform']) ?></span>
            <span class="social-platform"><?= e($link['label']) ?> -&gt;</span>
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

      <form class="contact-form" id="contactForm" action="<?= e(app_url('contact-submit.php')) ?>" method="post" novalidate>
        <?= csrf_field() ?>
        <div class="hp-field" aria-hidden="true">
          <label for="website">Website</label>
          <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
        </div>

        <?php if ($message = flash('success')): ?>
          <div class="alert success" role="status"><?= e($message) ?></div>
        <?php endif; ?>
        <?php if ($message = flash('error')): ?>
          <div class="alert error" role="alert"><?= e($message) ?></div>
        <?php endif; ?>
        <div class="form-alert" id="contactFormAlert" role="alert" hidden></div>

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
</main>

<script>
window.PORTFOLIO_DATA = {
  phrases: <?= json_encode($typingPhrases, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>,
  tracks: <?= json_encode($musicTracks, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>,
  stats: <?= json_encode($heroStats, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>,
  staticForm: false,
  contactEmail: <?= json_encode((string) ($profile['email'] ?? 'raihanwijayaputra9.0@gmail.com'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>
};
</script>
<script src="<?= e(asset_url('js/app.js')) ?>"></script>
<?php require APP_PATH . '/includes/public-footer.php'; ?>
