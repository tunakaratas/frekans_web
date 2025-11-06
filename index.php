<?php
require_once 'config/config.php';
require_once 'includes/language.php';

$db = new Database();
$totalDiseases = count($db->getAllDiseases());

$pdo = $db->getConnection();
$stmt = $pdo->query("SELECT COUNT(*) FROM audio_files");
$totalAudioFiles = $stmt->fetchColumn();

include 'includes/header.php';
?>

<main class="main-content">
    <section class="hero-section">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title"><?php echo $language->get('home.hero_title', 'Frequency Healing Therapy'); ?></h1>
                <p class="hero-subtitle"><?php echo $language->get('home.hero_subtitle', 'Professional therapeutic frequency sessions designed for your wellness journey'); ?></p>
                <div class="hero-actions">
                    <a href="diseases.php" class="btn btn-primary btn-large">
                        <?php echo $language->get('home.browse_diseases', 'Browse Diseases'); ?>
                    </a>
                    <a href="about.php" class="btn btn-secondary btn-large">
                        <?php echo $language->get('home.learn_more', 'Learn More'); ?>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="features-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title"><?php echo $language->get('home.features_title', 'Comprehensive Therapy Platform'); ?></h2>
                <p class="section-description"><?php echo $language->get('home.features_subtitle', 'Professional-grade frequency therapy solutions'); ?></p>
            </div>
            
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="28" height="28">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"></path>
                        </svg>
                    </div>
                    <h3 class="feature-title"><?php echo $language->get('home.feature_audio_title', 'High-Quality Audio Sessions'); ?></h3>
                    <p class="feature-description"><?php echo $language->get('home.feature_audio_desc', 'Professional square wave frequency sessions optimized for therapeutic effectiveness'); ?></p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="28" height="28">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="feature-title"><?php echo $language->get('home.feature_extensive_title', 'Extensive Disease Library'); ?></h3>
                    <p class="feature-description"><?php echo $language->get('home.feature_extensive_desc', 'Comprehensive collection of therapeutic frequencies for numerous medical conditions'); ?></p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="28" height="28">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <h3 class="feature-title"><?php echo $language->get('home.feature_player_title', 'Professional Audio Player'); ?></h3>
                    <p class="feature-description"><?php echo $language->get('home.feature_player_desc', 'Advanced playback controls with seamless session management and progress tracking'); ?></p>
                </div>
            </div>
        </div>
    </section>

    <section class="stats-section">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $totalDiseases; ?></div>
                    <div class="stat-label"><?php echo $language->get('home.stat_diseases', 'Medical Conditions'); ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo number_format($totalAudioFiles); ?></div>
                    <div class="stat-label"><?php echo $language->get('home.stat_sessions', 'Frequency Sessions'); ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo number_format($totalAudioFiles * 3); ?></div>
                    <div class="stat-label"><?php echo $language->get('home.stat_minutes', 'Total Minutes'); ?></div>
                </div>
            </div>
        </div>
    </section>

    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <h2 class="cta-title"><?php echo $language->get('home.cta_title', 'Begin Your Therapy Journey'); ?></h2>
                <p class="cta-description"><?php echo $language->get('home.cta_desc', 'Explore our comprehensive library and discover the right frequency therapy for your needs'); ?></p>
                <a href="diseases.php" class="btn btn-primary btn-large">
                    <?php echo $language->get('home.get_started', 'Get Started'); ?>
                </a>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
