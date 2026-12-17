<?php
// ============================================
// 1) TRAITEMENT : data + logique (PHP fo9)
// ============================================

// Tableau associatif : profil
$profile = [
    'name'     => 'Mohamed Boualoul',
    'username' => '@mohamed',
    'role'     => 'Designer & developer',
    'avatar'   => 'assest/img/IMG_1467.jpeg',
    'badge'    => 'hada PORTFOLIO DYALI :)',
];

// Tableau de tableaux associatifs : liens sociaux
$socials = [
    ['label' => 'Instagram', 'icon' => 'assest/icons/instagram.png', 'url' => '#'],
    ['label' => 'YouTube',   'icon' => 'assest/icons/youtube.png',   'url' => '#'],
    ['label' => 'Portfolio', 'icon' => 'assest/icons/portfolio.png', 'url' => '#'],
];

// Tableau de tableaux associatifs : projets
$projects = [
    [
        'title'       => 'Portfolio Website',
        'description' => 'A personal portfolio to showcase my skills and projects.',
        'icon'        => 'assest/icons/portfolio (1).png',
        'link'        => 'landing/landing.html',
    ],
    [
        'title'       => 'Landing Page',
        'description' => 'A responsive landing page built with HTML and CSS.',
        'icon'        => 'assest/icons/architecture-and-city.png',
        'link'        => '',
    ],
    [
        'title'       => 'Login Page',
        'description' => 'A modern login interface with responsive design.',
        'icon'        => 'assest/icons/user.png',
        'link'        => '', // vide = pas encore disponible
    ],
];

// Variables simples
$siteName = 'GOSLINE';
$year     = date('Y');
$nbProjects = count($projects);

// Petite fonction pour sécuriser l'affichage
function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" type="image/png" href="assest/img/favicon.png" />
    <title>Portfolio - <?= e($profile['name']) ?></title>
</head>
<body>

<!-- ============================================ -->
<!-- 2) AFFICHAGE : HTML + echo / foreach / if    -->
<!-- ============================================ -->

<header class="navbar">
  <div class="container">
    <a href="index.php" class="logo">
      <img src="assest/img/logo.png" alt="<?= e($siteName) ?> logo" class="logo-img" />
      <b>GOS<span>LINE</span></b>
    </a>
    <div class="nav-menu" id="navMenu">
      <nav class="nav-links">
        <a href="#features">Projects (<?= $nbProjects ?>)</a>
      </nav>
    </div>
  </div>
</header>

<main>
  <section class="hero">
    <div class="container hero-grid">

      <div class="hero-text">
        <span class="badge glass fade-up"><?= e($profile['badge']) ?></span>
        <h1 class="fade-up delay-1">
          xkon ?
          <span class="gradient-text"><?= e($profile['name']) ?></span>
        </h1>
      </div>

      <div class="hero-visual fade-up delay-3">
        <div class="phone-glass">
          <div class="phone-avatar">
            <img src="<?= e($profile['avatar']) ?>" alt="me">
          </div>
          <h3><?= e($profile['username']) ?></h3>
          <p><?= e($profile['role']) ?></p>

          <!-- liens sociaux dynamiques -->
          <?php foreach ($socials as $social): ?>
            <a href="<?= e($social['url']) ?>" class="phone-link">
              <?= e($social['label']) ?>
              <img src="<?= e($social['icon']) ?>" alt="<?= e($social['label']) ?>">
            </a>
          <?php endforeach; ?>
        </div>
      </div>

    </div>
  </section>

  <section class="features" id="features">
    <div class="container">
      <h2 class="section-title reveal">projects</h2>
      <div class="features-grid">

        <?php foreach ($projects as $project): ?>
          <article class="feature-card glass reveal">

            <?php if (!empty($project['link'])): ?>
              <!-- projet disponible : icône cliquable -->
              <a href="<?= e($project['link']) ?>" class="feature-icon">
                <img src="<?= e($project['icon']) ?>" alt="<?= e($project['title']) ?>">
              </a>
            <?php else: ?>
              <!-- projet pas encore prêt : icône sans lien -->
              <span class="feature-icon">
                <img src="<?= e($project['icon']) ?>" alt="<?= e($project['title']) ?>">
              </span>
            <?php endif; ?>

            <h3><?= e($project['title']) ?></h3>
            <p><?= e($project['description']) ?></p>

            <?php if (empty($project['link'])): ?>
              <p><em>Coming soon...</em></p>
            <?php endif; ?>

          </article>
        <?php endforeach; ?>

      </div>
    </div>
  </section>
</main>

<footer>
  <div class="container footer-grid">
    <a href="index.php" class="logo">
      <img src="assest/img/logo.png" alt="" class="logo-img" />
      <b>GOS<span>LINE</span></b>
    </a>
  </div>
  <p class="copyright">© <?= $year ?> <?= e(strtolower($siteName)) ?> — Built with PHP, HTML &amp; CSS</p>
</footer>

</body>
</html>