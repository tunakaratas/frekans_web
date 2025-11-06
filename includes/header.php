<?php
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: strict-origin-when-cross-origin');
if ($is_production) {
    header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
}
?>
<!DOCTYPE html>
<html lang="<?php echo htmlspecialchars($language->getCurrentLanguage(), ENT_QUOTES, 'UTF-8'); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="format-detection" content="telephone=no">
    <meta name="theme-color" content="#2563eb" id="theme-color-meta">
    <meta name="apple-mobile-web-app-title" content="Frequency">
    <meta name="msapplication-TileColor" content="#2563eb">
    <link rel="dns-prefetch" href="//fonts.googleapis.com">
    <link rel="preconnect" href="/frekans_web" crossorigin>
    <link rel="manifest" href="/frekans_web/manifest.json">
    <link rel="preload" href="/frekans_web/assets/css/light.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <link rel="preload" href="/frekans_web/assets/js/main.js" as="script">
    <noscript><link rel="stylesheet" href="/frekans_web/assets/css/light.css"></noscript>
    <title><?php echo $language->get('site.title', 'Frequency Healing'); ?></title>
    <script>
    (function() {
        var link = document.createElement('link');
        link.rel = 'stylesheet';
        link.href = '/frekans_web/assets/css/light.css';
        link.media = 'print';
        link.onload = function() { this.media = 'all'; };
        document.head.appendChild(link);
    })();
    </script>
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-left">
                <button class="hamburger" id="hamburger" aria-label="Menu">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
                <div class="logo">
                    <a href="index.php"><?php echo $language->get('site.name', 'Frequency Healing'); ?></a>
                </div>
            </div>
            <div class="nav-right">
            </div>
            <ul class="nav-menu" id="navMenu">
                <li><a href="index.php">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    <span><?php echo $language->get('nav.home', 'Home'); ?></span>
                </a></li>
                <li><a href="diseases.php">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                    </svg>
                    <span><?php echo $language->get('nav.diseases', 'Diseases'); ?></span>
                </a></li>
                <li><a href="about.php">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span><?php echo $language->get('nav.about', 'About'); ?></span>
                </a></li>
                <li><a href="settings.php">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    <span><?php echo $language->get('nav.settings', 'Settings'); ?></span>
                </a></li>
            </ul>
        </div>
    </nav>
