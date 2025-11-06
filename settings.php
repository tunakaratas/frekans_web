<?php
require_once 'config/config.php';
require_once 'includes/language.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['language'])) {
        $lang = trim($_POST['language']);
        $allowedLangs = ['en', 'tr'];
        
        if (in_array($lang, $allowedLangs, true)) {
            $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
            $cookieLifetime = defined('COOKIE_LIFETIME') ? COOKIE_LIFETIME : (365 * 24 * 60 * 60);
            setcookie('language', $lang, [
                'expires' => time() + $cookieLifetime,
                'path' => '/',
                'domain' => '',
                'secure' => $secure,
                'httponly' => true,
                'samesite' => 'Strict'
            ]);
        }
    }
    header('Location: settings.php');
    exit;
}

$availableLanguages = [];
$languageFiles = glob(LANGUAGE_DIR . '*.json');
foreach ($languageFiles as $file) {
    $langCode = basename($file, '.json');
    $langName = $langCode === 'en' ? 'English' : ($langCode === 'tr' ? 'Türkçe' : ucfirst($langCode));
    $availableLanguages[$langCode] = $langName;
}

$currentLanguage = $language->getCurrentLanguage();

include 'includes/header.php';
?>

<main class="main-content">
    <div class="container">
        <div class="settings-page-container">
            <div class="settings-header">
                <h1 class="page-title"><?php echo $language->get('settings.title', 'Settings'); ?></h1>
                <p class="page-subtitle"><?php echo $language->get('settings.subtitle', 'Customize your platform experience'); ?></p>
            </div>
            
            <div class="settings-content">
                <form method="POST" action="settings.php" class="settings-form">
                    <div class="settings-section">
                        <h2 class="settings-section-title"><?php echo $language->get('settings.language_title', 'Language Preferences'); ?></h2>
                        <div class="form-group">
                            <label for="language" class="form-label"><?php echo $language->get('settings.language', 'Language'); ?></label>
                            <select name="language" id="language" class="form-control">
                                <?php foreach ($availableLanguages as $code => $name): ?>
                                    <option value="<?php echo htmlspecialchars($code); ?>" <?php echo $currentLanguage === $code ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($name); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <p class="form-help"><?php echo $language->get('settings.language_help', 'Select your preferred language for the interface'); ?></p>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <?php echo $language->get('settings.save', 'Save Settings'); ?>
                        </button>
                        <a href="index.php" class="btn btn-secondary">
                            <?php echo $language->get('settings.cancel', 'Cancel'); ?>
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>


