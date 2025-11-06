<?php
class Database {
    private $db;
    
    public function __construct() {
        $dbDirName = defined('DB_DIR') ? DB_DIR : 'database';
        $dbPathConfig = defined('DB_PATH') ? DB_PATH : 'database/frequencies.db';
        
        $dbDir = __DIR__ . '/../' . $dbDirName;
        
        if (strpos($dbPathConfig, '/') === 0 || strpos($dbPathConfig, '\\') === 0) {
            $dbPath = $dbPathConfig;
        } else {
            $dbFileName = basename($dbPathConfig);
            $dbPath = $dbDir . '/' . $dbFileName;
        }
        
        if (!is_dir($dbDir)) {
            if (!mkdir($dbDir, 0755, true)) {
                die('Error: Cannot create database directory. Please check permissions.');
            }
        }
        
        if (!is_writable($dbDir)) {
            @chmod($dbDir, 0755);
            
            if (!is_writable($dbDir)) {
                $currentPerms = substr(sprintf('%o', fileperms($dbDir)), -4);
                die('Error: Database directory is not writable. Current permissions: ' . htmlspecialchars($currentPerms, ENT_QUOTES, 'UTF-8') . '. Please run: chmod 755 ' . htmlspecialchars($dbDir, ENT_QUOTES, 'UTF-8'));
            }
        }
        
        if (file_exists($dbPath) && !is_writable($dbPath)) {
            @chmod($dbPath, 0644);
        }
        
        try {
            $this->db = new PDO('sqlite:' . $dbPath);
            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->db->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
            $this->initializeDatabase();
        } catch (PDOException $e) {
            error_log('Database connection error: ' . $e->getMessage());
            if ($is_production) {
                die('Database connection failed. Please contact administrator.');
            } else {
                die('Database Error: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
            }
        }
    }
    
    private function initializeDatabase() {
        $this->db->exec("CREATE TABLE IF NOT EXISTS diseases (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name_en TEXT NOT NULL,
            name_tr TEXT,
            description_en TEXT,
            description_tr TEXT,
            image_url TEXT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )");
        
        try {
            $this->db->exec("ALTER TABLE diseases ADD COLUMN name_tr TEXT");
        } catch (PDOException $e) {
        }
        try {
            $this->db->exec("ALTER TABLE diseases ADD COLUMN description_tr TEXT");
        } catch (PDOException $e) {
        }
        
        $this->db->exec("CREATE TABLE IF NOT EXISTS audio_files (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            disease_id INTEGER NOT NULL,
            title_en TEXT NOT NULL,
            title_tr TEXT,
            file_path TEXT NOT NULL,
            duration INTEGER,
            frequency_hz INTEGER,
            description_en TEXT,
            description_tr TEXT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (disease_id) REFERENCES diseases(id) ON DELETE CASCADE
        )");
        
        try {
            $this->db->exec("ALTER TABLE audio_files ADD COLUMN title_tr TEXT");
        } catch (PDOException $e) {
        }
        try {
            $this->db->exec("ALTER TABLE audio_files ADD COLUMN description_tr TEXT");
        } catch (PDOException $e) {
        }
        
        $this->db->exec("CREATE TABLE IF NOT EXISTS settings (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            setting_key TEXT UNIQUE NOT NULL,
            setting_value TEXT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )");
    }
    
    public function getConnection() {
        return $this->db;
    }
    
    public function getAllDiseases($lang = 'en') {
        if ($lang === 'tr') {
            $stmt = $this->db->query("SELECT id, 
                COALESCE(NULLIF(name_tr, ''), name_en) as name,
                COALESCE(NULLIF(description_tr, ''), description_en) as description,
                name_en, name_tr, description_en, description_tr, image_url, created_at
                FROM diseases 
                ORDER BY COALESCE(NULLIF(name_tr, ''), name_en) ASC");
        } else {
            $stmt = $this->db->query("SELECT id, 
                name_en as name, description_en as description,
                name_en, name_tr, description_en, description_tr, image_url, created_at
                FROM diseases 
                ORDER BY name_en ASC");
        }
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getDiseaseById($id, $lang = 'en') {
        if ($lang === 'tr') {
            $stmt = $this->db->prepare("SELECT id, 
                COALESCE(NULLIF(name_tr, ''), name_en) as name,
                COALESCE(NULLIF(description_tr, ''), description_en) as description,
                name_en, name_tr, description_en, description_tr, image_url, created_at
                FROM diseases WHERE id = ?");
        } else {
            $stmt = $this->db->prepare("SELECT id, 
                name_en as name, description_en as description,
                name_en, name_tr, description_en, description_tr, image_url, created_at
                FROM diseases WHERE id = ?");
        }
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function getAudioFilesByDiseaseId($diseaseId, $lang = 'en') {
        if ($lang === 'tr') {
            $stmt = $this->db->prepare("SELECT id, disease_id,
                COALESCE(NULLIF(title_tr, ''), title_en) as title,
                COALESCE(NULLIF(description_tr, ''), description_en) as description,
                title_en, title_tr, description_en, description_tr,
                file_path, duration, frequency_hz, created_at
                FROM audio_files WHERE disease_id = ? ORDER BY id ASC");
        } else {
            $stmt = $this->db->prepare("SELECT id, disease_id,
                title_en as title, description_en as description,
                title_en, title_tr, description_en, description_tr,
                file_path, duration, frequency_hz, created_at
                FROM audio_files WHERE disease_id = ? ORDER BY id ASC");
        }
        $stmt->execute([$diseaseId]);
        $files = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if (empty($files)) {
            if ($lang === 'tr') {
                $stmt = $this->db->query("
                    SELECT DISTINCT 
                        COALESCE(NULLIF(title_tr, ''), title_en) as title,
                        COALESCE(NULLIF(description_tr, ''), description_en) as description,
                        title_en, title_tr, description_en, description_tr,
                        file_path, 
                        duration, 
                        frequency_hz, 
                        MIN(id) as id,
                        MIN(created_at) as created_at
                    FROM audio_files 
                    GROUP BY file_path, title_en, title_tr, duration, frequency_hz, description_en, description_tr
                    ORDER BY id ASC
                ");
            } else {
                $stmt = $this->db->query("
                    SELECT DISTINCT 
                        title_en as title,
                        description_en as description,
                        title_en, title_tr, description_en, description_tr,
                        file_path, 
                        duration, 
                        frequency_hz, 
                        MIN(id) as id,
                        MIN(created_at) as created_at
                    FROM audio_files 
                    GROUP BY file_path, title_en, duration, frequency_hz, description_en
                    ORDER BY id ASC
                ");
            }
            $files = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            if (empty($files)) {
                if ($lang === 'tr') {
                    $stmt = $this->db->query("SELECT id, disease_id,
                        COALESCE(NULLIF(title_tr, ''), title_en) as title,
                        COALESCE(NULLIF(description_tr, ''), description_en) as description,
                        title_en, title_tr, description_en, description_tr,
                        file_path, duration, frequency_hz, created_at
                        FROM audio_files ORDER BY id ASC LIMIT 30");
                } else {
                    $stmt = $this->db->query("SELECT id, disease_id,
                        title_en as title, description_en as description,
                        title_en, title_tr, description_en, description_tr,
                        file_path, duration, frequency_hz, created_at
                        FROM audio_files ORDER BY id ASC LIMIT 30");
                }
                $files = $stmt->fetchAll(PDO::FETCH_ASSOC);
            }
        }
        
        return $files;
    }
}
?>

