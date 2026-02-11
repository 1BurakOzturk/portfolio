<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Model</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">

</head>
<header class="site-header" id="siteHeader">
  <div class="header-inner">
    <div class="brand">Burak Öztürk</div>

    <nav class="nav">
      <a href="index.php" data-en="Home" data-tr="Anasayfa">Home</a>
      <a href="work.php" data-en="Work" data-tr="Projeler">Work</a>
      <a href="approach.php" data-en="Approach" data-tr="Yaklaşım">Approach</a>
      <a href="contact.php" data-en="Contact" data-tr="İletişim">Contact</a>
    </nav>

    <div class="lang-switch">
      <button data-lang="en" class="active">EN</button>
      <span>/</span>
      <button data-lang="tr">TR</button>
      <button id="themeToggle" class="theme-btn" aria-label="Toggle Theme" style="margin-left:12px; border:none; background:none; cursor:pointer; color:var(--soft);">
        <svg class="sun-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"></circle><line x1="12" y1="1" x2="12" y2="3"></line><line x1="12" y1="21" x2="12" y2="23"></line><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line><line x1="1" y1="12" x2="3" y2="12"></line><line x1="21" y1="12" x2="23" y2="12"></line><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line></svg>
        <svg class="moon-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none;"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg>
      </button>

      <!-- Mobile Menu Toggle -->
      <button class="mobile-toggle" aria-label="Toggle Menu">
        <span></span>
        <span></span>
      </button>

    </div>
  </div>

    </div>
  </div>

</header>

<!-- Mobile Nav -->
<div class="mobile-nav">
  <div class="header-inner" style="justify-content: flex-end; padding-top: 20px; width: 100%;">
      <!-- Optional close button inside nav -->
  </div>
  <a href="index.php" data-en="Home" data-tr="Anasayfa">Home</a>
  <a href="work.php" data-en="Work" data-tr="Projeler">Work</a>
  <a href="approach.php" data-en="Approach" data-tr="Yaklaşım">Approach</a>
  <a href="contact.php" data-en="Contact" data-tr="İletişim">Contact</a>
</div>
<script>
    const themeToggle = document.getElementById('themeToggle');
    const html = document.documentElement;
    const sunIcon = document.querySelector('.sun-icon');
    const moonIcon = document.querySelector('.moon-icon');

    // Check saved theme or system preference
    const savedTheme = localStorage.getItem('theme');
    const systemDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

    if (savedTheme === 'dark' || (!savedTheme && systemDark)) {
        html.setAttribute('data-theme', 'dark');
        sunIcon.style.display = 'none';
        moonIcon.style.display = 'block';
    } else {
        html.setAttribute('data-theme', 'light');
        sunIcon.style.display = 'block';
        moonIcon.style.display = 'none';
    }

    themeToggle.addEventListener('click', () => {
        const currentTheme = html.getAttribute('data-theme');
        const newTheme = currentTheme === 'light' ? 'dark' : 'light';
        
        html.setAttribute('data-theme', newTheme);
        localStorage.setItem('theme', newTheme);

        if (newTheme === 'dark') {
            sunIcon.style.display = 'none';
            moonIcon.style.display = 'block';
        } else {
            sunIcon.style.display = 'block';
            moonIcon.style.display = 'none';
        }
    });
</script>
