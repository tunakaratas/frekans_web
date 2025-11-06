<?php
require_once 'config/config.php';
require_once 'includes/language.php';

include 'includes/header.php';
?>

<main class="main-content">
    <div class="container">
        <div class="about-page-container">
            <div class="about-header">
                <h1 class="page-title"><?php echo $language->get('about.title', 'About Frequency Healing'); ?></h1>
                <p class="page-subtitle"><?php echo $language->get('about.subtitle', 'Professional therapeutic frequency platform'); ?></p>
            </div>
            
            <div class="about-content-grid">
                <div class="about-main">
                    <section class="about-section about-section-overview">
                        <div class="about-section-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="28" height="28">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </div>
                        <h2 class="about-section-title"><?php echo $language->get('about.overview_title', 'Platform Overview'); ?></h2>
                        <p class="about-text"><?php echo $language->get('about.overview_text', 'Frequency Healing Therapy is a comprehensive digital platform designed to provide therapeutic frequency sessions for a wide range of medical conditions. Our system utilizes scientifically-formulated square wave frequencies that are optimized for therapeutic effectiveness.'); ?></p>
                    </section>
                    
                    <section class="about-section about-section-technology">
                        <div class="about-section-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="28" height="28">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                            </svg>
                        </div>
                        <h2 class="about-section-title"><?php echo $language->get('about.technology_title', 'Technology & Methodology'); ?></h2>
                        <p class="about-text"><?php echo $language->get('about.technology_text', 'Each frequency session is generated using precise square wave algorithms, ensuring consistent and reliable therapeutic output. Sessions are standardized at 3-minute durations, allowing for optimal therapeutic exposure while maintaining user convenience.'); ?></p>
                    </section>
                    
                    <section class="about-section about-section-features">
                        <div class="about-section-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="28" height="28">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h2 class="about-section-title"><?php echo $language->get('about.features_title', 'Key Features'); ?></h2>
                        <ul class="about-features-list">
                            <li>
                                <span class="feature-check">✓</span>
                                <span class="feature-text"><?php echo $language->get('about.feature_1', 'Extensive library of medical conditions'); ?></span>
                            </li>
                            <li>
                                <span class="feature-check">✓</span>
                                <span class="feature-text"><?php echo $language->get('about.feature_2', 'Multiple frequency sessions per condition'); ?></span>
                            </li>
                            <li>
                                <span class="feature-check">✓</span>
                                <span class="feature-text"><?php echo $language->get('about.feature_3', 'Professional-grade audio quality'); ?></span>
                            </li>
                            <li>
                                <span class="feature-check">✓</span>
                                <span class="feature-text"><?php echo $language->get('about.feature_4', 'Advanced playback controls'); ?></span>
                            </li>
                            <li>
                                <span class="feature-check">✓</span>
                                <span class="feature-text"><?php echo $language->get('about.feature_5', 'Intuitive user interface'); ?></span>
                            </li>
                        </ul>
                    </section>
                </div>
                
                <div class="about-sidebar">
                    <div class="about-info-card info-card-platform">
                        <div class="info-card-header">
                            <div class="info-card-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="24" height="24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                </svg>
                            </div>
                            <h3 class="info-card-title"><?php echo $language->get('about.info_title', 'Platform Information'); ?></h3>
                        </div>
                        <div class="info-items-container">
                            <div class="info-item">
                                <div class="info-item-left">
                                    <div class="info-item-icon">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="18" height="18">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                        </svg>
                                    </div>
                                    <span class="info-label"><?php echo $language->get('about.version', 'Version'); ?></span>
                                </div>
                                <span class="info-value"><?php echo SITE_VERSION; ?></span>
                            </div>
                            <div class="info-item">
                                <div class="info-item-left">
                                    <div class="info-item-icon">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="18" height="18">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                    <span class="info-label"><?php echo $language->get('about.platform', 'Platform'); ?></span>
                                </div>
                                <span class="info-value">Web-Based</span>
                            </div>
                            <div class="info-item">
                                <div class="info-item-left">
                                    <div class="info-item-icon">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="18" height="18">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path>
                                        </svg>
                                    </div>
                                    <span class="info-label"><?php echo $language->get('about.compatibility', 'Compatibility'); ?></span>
                                </div>
                                <span class="info-value">All Modern Browsers</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="about-info-card info-card-usage">
                        <div class="info-card-header">
                            <div class="info-card-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="24" height="24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                            <h3 class="info-card-title"><?php echo $language->get('about.usage_title', 'Usage Guidelines'); ?></h3>
                        </div>
                        <div class="info-guidelines">
                            <div class="guideline-step">
                                <div class="guideline-step-number">1</div>
                                <div class="guideline-content">
                                    <p class="guideline-title"><?php echo $language->get('about.usage_step1_title', 'Select Condition'); ?></p>
                                    <p class="info-text"><?php echo $language->get('about.usage_step1_text', 'Browse our library and select a medical condition you want to explore.'); ?></p>
                                </div>
                            </div>
                            <div class="guideline-step">
                                <div class="guideline-step-number">2</div>
                                <div class="guideline-content">
                                    <p class="guideline-title"><?php echo $language->get('about.usage_step2_title', 'Choose Session'); ?></p>
                                    <p class="info-text"><?php echo $language->get('about.usage_step2_text', 'Select a frequency session from the available options.'); ?></p>
                                </div>
                            </div>
                            <div class="guideline-step">
                                <div class="guideline-step-number">3</div>
                                <div class="guideline-content">
                                    <p class="guideline-title"><?php echo $language->get('about.usage_step3_title', 'Start Therapy'); ?></p>
                                    <p class="info-text"><?php echo $language->get('about.usage_step3_text', 'Use our professional audio player for optimal therapeutic experience.'); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>


