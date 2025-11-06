<?php
class Language {
    private $currentLanguage;
    private $translations;
    
    public function __construct($lang = 'en') {
        $this->currentLanguage = $lang;
        $this->loadTranslations();
    }
    
    private function loadTranslations() {
        $allowedLangs = ['en', 'tr'];
        if (!in_array($this->currentLanguage, $allowedLangs, true)) {
            $this->currentLanguage = DEFAULT_LANGUAGE;
        }
        
        $langBase = basename($this->currentLanguage);
        $langBase = preg_replace('/[^a-zA-Z0-9]/', '', $langBase);
        $langFile = LANGUAGE_DIR . $langBase . '.json';
        $realPath = realpath($langFile);
        $langDir = realpath(LANGUAGE_DIR);
        
        if ($realPath === false || strpos($realPath, $langDir) !== 0) {
            $this->translations = [];
            return;
        }
        
        if (file_exists($realPath) && is_readable($realPath)) {
            $content = file_get_contents($realPath);
            if ($content === false) {
                $this->translations = [];
                return;
            }
            
            $this->translations = json_decode($content, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                error_log('JSON decode error in language file');
                $this->translations = [];
            }
        } else {
            $this->translations = [];
        }
    }
    
    public function get($key, $default = '') {
        if (empty($key) || !is_string($key)) {
            return $default ? $default : '';
        }
        
        $keys = explode('.', $key);
        $value = $this->translations;
        
        foreach ($keys as $k) {
            $k = trim($k);
            if (empty($k)) {
                continue;
            }
            if (isset($value[$k]) && is_array($value)) {
                $value = $value[$k];
            } else {
                return $default ? $default : $key;
            }
        }
        
        return is_string($value) || is_numeric($value) ? $value : ($default ? $default : $key);
    }
    
    public function getCurrentLanguage() {
        return $this->currentLanguage;
    }
    
    public function setLanguage($lang) {
        $this->currentLanguage = $lang;
        $this->loadTranslations();
    }
}

$lang = DEFAULT_LANGUAGE;
if (isset($_COOKIE['language'])) {
    $cookieLang = trim($_COOKIE['language']);
    $allowedLangs = ['en', 'tr'];
    if (in_array($cookieLang, $allowedLangs, true)) {
        $lang = $cookieLang;
    }
}
$language = new Language($lang);
?>



