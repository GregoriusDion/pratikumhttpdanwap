<?php require __DIR__ . "/data.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($profile["name"]) ?> | Portfolio</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <div class="pill-nav-wrapper">
    <nav class="pill-nav" id="pillNav">
      <div class="nav-pill-bg" id="navPillBg">
        <span class="nav-mascot" aria-hidden="true">
          <span class="eye"></span>
          <span class="eye"></span>
        </span>
      </div>
      <a href="#home" class="nav-link active" data-target="home">Home</a>
      <a href="#about" class="nav-link" data-target="about">About</a>
      <a href="#projects" class="nav-link" data-target="projects">Projects</a>
    </nav>
  </div>

  <div class="dark-zone">
    <div class="topo-overlay"></div>

    <section id="home" class="hero">
      <div class="hero-bg" style="background-image: url('img/hero.jpg');"></div>
      <div class="hero-glow"></div>
      <div class="hero-vignette"></div>
      <div class="hero-content reveal">
        <span class="hero-badge">PENS • Politeknik Elektronika Negeri Surabaya</span>
        <h1 class="hero-title">WELCOME TO MY<br>PORTFOLIO</h1>
        <p class="hero-sub">Gregorius Dion Putro Herlambang</p>

        <div class="hero-skills">
          <span>PHP &amp; Web App</span>
          <span>Java OOP</span>
          <span>IoT &amp; Hardware</span>
          <span>Visual Novel</span>
        </div>

        <div class="hero-actions">
          <a href="#about" class="btn btn-primary">Explore About</a>
          <a href="#projects" class="btn btn-dark">View Projects</a>
        </div>

        <a href="#about" class="hero-scroll-hint">Scroll to About Me ↓</a>
      </div>
    </section>

    <section id="about" class="container section-block">
      <h2 class="section-title reveal">About Me</h2>

      <div class="about-grid">
        <div class="about-left reveal">
          <p class="about-hi">Hi, I'm</p>
          <h3 class="about-name">Gregorius Dion Putro Herlambang</h3>
          <div class="btn-group">
            <a href="#projects" class="btn btn-primary">&lt;&gt; View Projects</a>
            <a href="#skills" class="btn btn-dark">★ Skills</a>
          </div>
        </div>

        <div class="about-center reveal">
          <div class="portrait-stage">
            <span class="portrait-initial">GD</span>
            <img src="img/foto-dion.png" alt="Foto Dion" class="portrait-base" onerror="this.style.display='none'">
          </div>
        </div>

        <div class="about-right reveal">
          <p class="about-desc">Mahasiswa Politeknik Elektronika Negeri Surabaya (PENS) yang suka membangun hal-hal nyata: aplikasi web full-stack, game visual novel, sampai alat IoT untuk riset PKM.</p>
          <p class="about-desc">Aku senang menyelesaikan proyek dari ide sampai jadi produk yang bisa dipakai.</p>
        </div>
      </div>

      <div class="edu-exp-grid">
        <div class="edu-col reveal">
          <h3 class="col-heading">Education</h3>
          <div class="timeline-list">
            <div class="timeline-card">
              <span class="step-badge">1</span>
              <div class="school-logo logo-fallback">P</div>
              <div class="timeline-info">
                <h4>Politeknik Elektronika Negeri Surabaya</h4>
                <p>Program vokasi bidang teknologi &amp; multimedia</p>
                <span class="tag-pill">Mahasiswa Aktif</span>
              </div>
            </div>
          </div>

          <h3 class="col-heading col-heading-gap" id="skills">Skills</h3>
          <div class="skill-wrap">
            <?php foreach ($skills as $s): ?>
            <span class="skill-chip"><?= e($s) ?></span>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="exp-col reveal">
          <h3 class="col-heading">Experience</h3>
          <div class="timeline-list">
            <?php foreach ($experience as $x): ?>
            <div class="timeline-card">
              <div class="timeline-info">
                <h4><?= e($x['title']) ?></h4>
                <p><?= e($x['desc']) ?></p>
                <span class="tag-pill"><?= e($x['tag']) ?></span>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <div class="folders-row reveal">
        <a href="#projects" class="glass-folder">
          <div class="folder-back"></div>
          <div class="folder-papers">
            <span class="paper p1 paper-art a1">&lt;/&gt;</span>
            <span class="paper p2 paper-art a2">PHP</span>
            <span class="paper p3 paper-art a3">C</span>
          </div>
          <div class="folder-front">
            <div>
              <span class="folder-count">3</span>
              <span class="folder-label">Web Apps</span>
            </div>
            <span class="folder-dots">•••</span>
          </div>
        </a>

        <a href="#projects" class="glass-folder">
          <div class="folder-back"></div>
          <div class="folder-papers">
            <span class="paper p1 paper-art a2">★</span>
            <span class="paper p2 paper-art a1">VN</span>
          </div>
          <div class="folder-front">
            <div>
              <span class="folder-count">2</span>
              <span class="folder-label">Visual Novels</span>
            </div>
            <span class="folder-dots">•••</span>
          </div>
        </a>

        <a href="#projects" class="glass-folder">
          <div class="folder-back"></div>
          <div class="folder-papers">
            <span class="paper p1 paper-art a3"><img src="img/cover/hydropoint.png" alt="Hydropoint" onerror="this.style.display=\'none\'"></span>
            <span class="paper p2 paper-art a1">IoT</span>
          </div>
          <div class="folder-front">
            <div>
              <span class="folder-count">2</span>
              <span class="folder-label">Research &amp; Event</span>
            </div>
            <span class="folder-dots">•••</span>
          </div>
        </a>
      </div>
    </section>

    <div class="giant-banner">
      <span>PORTFOLIO</span>
    </div>
  </div>

  <div class="light-zone">
    <div class="topo-light-overlay"></div>

    <section id="projects" class="container section-block">
      <h2 class="section-title light-title reveal">Projects</h2>

      <div class="gp-grid reveal">
        <?php foreach ($projects as $i => $p): ?>
        <article class="gp-card<?= !empty($p['wide']) ? ' gp-wide' : '' ?>">
          <div class="gp-thumb t<?= $i + 1 ?>"><img src="img/cover/<?= e($p['cover']) ?>.png" alt="<?= e($p['name']) ?>" onerror="this.style.display='none'"></div>
          <div class="gp-body">
            <span class="gp-tag"><?= e($p['tag']) ?></span>
            <h4><?= e($p['name']) ?></h4>
            <p><?= e($p['desc']) ?></p>
          </div>
        </article>
        <?php endforeach; ?>
      </div>
    </section>

    <footer class="site-footer">
      &copy; <?= date("Y") ?> <?= e($profile["name"]) ?> • All Rights Reserved.
    </footer>
  </div>

  <script>
    const navLinks = document.querySelectorAll('.nav-link');
    const pillBg = document.getElementById('navPillBg');

    function movePill(el) {
      if (!el || !pillBg) return;
      pillBg.style.width = el.offsetWidth + 'px';
      pillBg.style.transform = `translateX(${el.offsetLeft - 6}px)`;
      navLinks.forEach(l => l.classList.remove('active'));
      el.classList.add('active');
    }

    const current = () => document.querySelector('.nav-link.active') || navLinks[0];
    window.addEventListener('load', () => movePill(current()));
    window.addEventListener('resize', () => movePill(current()));
    navLinks.forEach(l => l.addEventListener('click', () => movePill(l)));

    const sectionIds = ['home', 'about', 'projects'];
    window.addEventListener('scroll', () => {
      const pos = window.scrollY + 260;
      sectionIds.forEach(id => {
        const sec = document.getElementById(id);
        if (sec && pos >= sec.offsetTop && pos < sec.offsetTop + sec.offsetHeight) {
          const link = document.querySelector(`.nav-link[data-target="${id}"]`);
          if (link && !link.classList.contains('active')) movePill(link);
        }
      });
    });

    const io = new IntersectionObserver(entries => {
      entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('visible'); });
    }, { threshold: 0.12 });
    document.querySelectorAll('.reveal').forEach(el => io.observe(el));
  </script>

</body>
</html>
