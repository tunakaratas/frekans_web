<?php
require_once 'config/config.php';
require_once 'includes/language.php';

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$db = new Database();
$diseaseId = filter_var($_GET['id'], FILTER_VALIDATE_INT, [
    'options' => [
        'min_range' => 1,
        'max_range' => PHP_INT_MAX
    ]
]);

if ($diseaseId === false || $diseaseId === null) {
    header('Location: index.php');
    exit;
}

$currentLang = $language->getCurrentLanguage();
$disease = $db->getDiseaseById($diseaseId, $currentLang);
$audioFiles = $db->getAudioFilesByDiseaseId($diseaseId, $currentLang);

if (!$disease) {
    header('Location: index.php');
    exit;
}

include 'includes/header.php';
?>

<main class="main-content">
    <div class="container">
        <div class="disease-page-header">
            <a href="diseases.php" class="back-button">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                <span><?php echo $language->get('disease.back', 'Back to Diseases'); ?></span>
            </a>
            
            <div class="disease-info-header">
                <div class="disease-title-section">
                    <h1 class="disease-page-title"><?php echo htmlspecialchars($disease['name'] ?? $disease['name_en']); ?></h1>
                    <?php if (!empty($disease['description'] ?? $disease['description_en'])): ?>
                        <p class="disease-info-description"><?php echo htmlspecialchars($disease['description'] ?? $disease['description_en']); ?></p>
                    <?php endif; ?>
                    <?php if (!empty($audioFiles)): ?>
                    <div class="disease-stats">
                        <span class="stat-item">
                            <span class="stat-number"><?php echo count($audioFiles); ?></span>
                            <span class="stat-label"><?php echo $language->get('disease.sessions', 'Sessions'); ?></span>
                        </span>
                        <span class="stat-divider">•</span>
                        <span class="stat-item">
                            <span class="stat-number"><?php echo count($audioFiles) * 3; ?></span>
                            <span class="stat-label"><?php echo $language->get('disease.minutes', 'Minutes'); ?></span>
                        </span>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <?php if (empty($audioFiles)): ?>
            <div class="empty-state">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="64" height="64">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"></path>
                </svg>
                <h3><?php echo $language->get('disease.no_sessions_title', 'No Frequency Sessions Available'); ?></h3>
                <p><?php echo $language->get('disease.no_audio', 'No audio files available for this disease.'); ?></p>
            </div>
        <?php else: ?>
            <div class="audio-sessions-list">
                <div class="sessions-header">
                    <div class="sessions-header-left">
                        <span class="sessions-count"><?php echo count($audioFiles) . ' ' . $language->get('disease.sessions', 'Sessions'); ?></span>
                    </div>
                </div>
                
                <div class="sessions-list-mobile">
                    <?php $index = 1; foreach ($audioFiles as $audio): ?>
                        <?php 
                        $sessionNum = str_pad($audio['id'] % 30 ?: 30, 2, '0', STR_PAD_LEFT);
                        $sessionId = str_pad($audio['id'], 2, '0', STR_PAD_LEFT);
                        
                        $audioPath = '/frekans_web/assets/audio/arrhythmia_session_' . htmlspecialchars($sessionNum, ENT_QUOTES, 'UTF-8') . '.wav';
                        
                        $docRoot = $_SERVER['DOCUMENT_ROOT'] ?? '';
                        $fileExists = false;
                        
                        if (file_exists($docRoot . $audioPath)) {
                            $fileExists = true;
                        } else {
                            $audioPath = '/frekans_web/assets/audio/arrhythmia_session_' . htmlspecialchars($sessionId, ENT_QUOTES, 'UTF-8') . '.wav';
                            if (file_exists($docRoot . $audioPath)) {
                                $fileExists = true;
                            } else {
                                $audioPath = '/frekans_web/assets/audio/frequency_session_' . htmlspecialchars($sessionNum, ENT_QUOTES, 'UTF-8') . '.wav';
                                if (file_exists($docRoot . $audioPath)) {
                                    $fileExists = true;
                                } else {
                                    $dbPath = $audio['file_path'] ?? '';
                                    if (!empty($dbPath)) {
                                        $dbPath = trim($dbPath);
                                        if (preg_match('/^https?:\/\//i', $dbPath)) {
                                            $audioPath = filter_var($dbPath, FILTER_VALIDATE_URL) ?: '/frekans_web/assets/audio/frequency_session_' . htmlspecialchars($sessionNum, ENT_QUOTES, 'UTF-8') . '.mp3';
                                        } else if (strpos($dbPath, '/') === 0) {
                                            $safePath = preg_replace('/\.\./', '', $dbPath);
                                            $safePath = preg_replace('/[^a-zA-Z0-9\/\-_\.]/', '', $safePath);
                                            if (strpos($safePath, '/frekans_web/assets/audio/') === 0) {
                                                $audioPath = $safePath;
                                            } else {
                                                $audioPath = '/frekans_web/assets/audio/frequency_session_' . htmlspecialchars($sessionNum, ENT_QUOTES, 'UTF-8') . '.mp3';
                                            }
                                        } else {
                                            $audioPath = '/frekans_web/assets/audio/frequency_session_' . htmlspecialchars($sessionNum, ENT_QUOTES, 'UTF-8') . '.mp3';
                                        }
                                    } else {
                                        $audioPath = '/frekans_web/assets/audio/frequency_session_' . htmlspecialchars($sessionNum, ENT_QUOTES, 'UTF-8') . '.mp3';
                                    }
                                }
                            }
                        }
                        ?>
                        <div class="session-card clickable-row" 
                            data-audio-id="<?php echo (int)$audio['id']; ?>" 
                            id="row-<?php echo (int)$audio['id']; ?>"
                            role="button"
                            tabindex="0"
                            aria-label="Play <?php echo htmlspecialchars($audio['title'] ?? $audio['title_en']); ?>">
                            <div class="session-card-header">
                                <div class="session-card-number">
                                    <span class="row-number"><?php echo $index++; ?></span>
                                </div>
                                <div class="session-card-info">
                                    <div class="session-title"><?php echo htmlspecialchars($audio['title'] ?? $audio['title_en']); ?></div>
                                    <?php if (!empty($audio['description'] ?? $audio['description_en'])): ?>
                                        <div class="session-description"><?php echo htmlspecialchars(substr($audio['description'] ?? $audio['description_en'], 0, 100)); ?></div>
                                    <?php endif; ?>
                                </div>
                                <div class="session-card-play-icon">
                                    <svg fill="currentColor" viewBox="0 0 24 24" width="24" height="24">
                                        <path d="M8 5v14l11-7z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="session-card-footer">
                                <span class="frequency-badge"><?php echo number_format($audio['frequency_hz'] ?? 0); ?> Hz</span>
                                <span class="duration-text"><?php echo !empty($audio['duration']) ? gmdate('i:s', $audio['duration']) : '3:00'; ?></span>
                            </div>
                        </div>
                        <audio id="audio-<?php echo (int)$audio['id']; ?>" 
                               preload="none" 
                               data-audio-id="<?php echo (int)$audio['id']; ?>">
                            <?php 
                            $mimeType = 'audio/wav';
                            if (strpos($audioPath, '.mp3') !== false) {
                                $mimeType = 'audio/mpeg';
                            } elseif (strpos($audioPath, '.ogg') !== false) {
                                $mimeType = 'audio/ogg';
                            }
                            echo '<source src="' . htmlspecialchars($audioPath) . '" type="' . $mimeType . '">';
                            
                            $sessionNum = str_pad($audio['id'] % 30 ?: 30, 2, '0', STR_PAD_LEFT);
                            $sessionId = str_pad($audio['id'], 2, '0', STR_PAD_LEFT);
                            
                            $fallbackPaths = [];
                            
                            $safeSessionNum = htmlspecialchars($sessionNum, ENT_QUOTES, 'UTF-8');
                            $safeSessionId = htmlspecialchars($sessionId, ENT_QUOTES, 'UTF-8');
                            
                            if (strpos($audioPath, 'arrhythmia_session') !== false) {
                                $fallbackPaths[] = '/frekans_web/assets/audio/frequency_session_' . $safeSessionNum . '.wav';
                                $fallbackPaths[] = '/frekans_web/assets/audio/frequency_session_' . $safeSessionId . '.wav';
                                $fallbackPaths[] = '/frekans_web/assets/audio/frequency_session_' . $safeSessionNum . '.mp3';
                            }
                            
                            if (strpos($audioPath, 'frequency_session') !== false) {
                                $fallbackPaths[] = '/frekans_web/assets/audio/arrhythmia_session_' . $safeSessionNum . '.wav';
                                $fallbackPaths[] = '/frekans_web/assets/audio/arrhythmia_session_' . $safeSessionId . '.wav';
                            }
                            
                            if ($sessionNum !== $sessionId) {
                                $fallbackPaths[] = '/frekans_web/assets/audio/arrhythmia_session_' . $safeSessionId . '.wav';
                                $fallbackPaths[] = '/frekans_web/assets/audio/frequency_session_' . $safeSessionId . '.wav';
                            }
                            
                            foreach ($fallbackPaths as $fallbackPath) {
                                if ($fallbackPath !== $audioPath) {
                                    $safeFallback = htmlspecialchars($fallbackPath, ENT_QUOTES, 'UTF-8');
                                    if (strpos($safeFallback, '/frekans_web/assets/audio/') === 0) {
                                        $fbMimeType = 'audio/wav';
                                        if (strpos($safeFallback, '.mp3') !== false) {
                                            $fbMimeType = 'audio/mpeg';
                                        }
                                        echo '<source src="' . $safeFallback . '" type="' . htmlspecialchars($fbMimeType, ENT_QUOTES, 'UTF-8') . '">';
                                    }
                                }
                            }
                            ?>
                            Your browser does not support the audio element.
                        </audio>
                    <?php endforeach; ?>
                </div>
                
                <div class="sessions-table-desktop">
                    <table class="sessions-table-content">
                        <thead>
                            <tr>
                                <th class="col-index">#</th>
                                <th class="col-title">Title</th>
                                <th class="col-frequency">Frequency</th>
                                <th class="col-duration">Duration</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $index = 1; foreach ($audioFiles as $audio): ?>
                                <?php 
                                $sessionNum = str_pad($audio['id'] % 30 ?: 30, 2, '0', STR_PAD_LEFT);
                                $sessionId = str_pad($audio['id'], 2, '0', STR_PAD_LEFT);
                                
                                $audioPath = '/frekans_web/assets/audio/arrhythmia_session_' . $sessionNum . '.wav';
                                
                                $docRoot = $_SERVER['DOCUMENT_ROOT'] ?? '';
                                
                                if (!file_exists($docRoot . $audioPath)) {
                                    $audioPath = '/frekans_web/assets/audio/arrhythmia_session_' . $sessionId . '.wav';
                                    if (!file_exists($docRoot . $audioPath)) {
                                        $audioPath = '/frekans_web/assets/audio/frequency_session_' . $sessionNum . '.wav';
                                        if (!file_exists($docRoot . $audioPath)) {
                                            $audioPath = '/frekans_web/assets/audio/frequency_session_' . $sessionNum . '.mp3';
                                        }
                                    }
                                }
                                ?>
                                <tr class="session-row clickable-row" 
                                    data-audio-id="<?php echo (int)$audio['id']; ?>" 
                                    id="row-desktop-<?php echo (int)$audio['id']; ?>"
                                    role="button"
                                    tabindex="0">
                                    <td class="col-index">
                                        <span class="row-number"><?php echo $index++; ?></span>
                                    </td>
                                    <td class="col-title">
                                        <div class="session-title-cell">
                                            <div class="session-title"><?php echo htmlspecialchars($audio['title'] ?? $audio['title_en']); ?></div>
                                            <?php if (!empty($audio['description'] ?? $audio['description_en'])): ?>
                                                <div class="session-description"><?php echo htmlspecialchars(substr($audio['description'] ?? $audio['description_en'], 0, 80)); ?></div>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td class="col-frequency">
                                        <span class="frequency-badge"><?php echo number_format($audio['frequency_hz'] ?? 0); ?> Hz</span>
                                    </td>
                                    <td class="col-duration">
                                        <span class="duration-text"><?php echo !empty($audio['duration']) ? gmdate('i:s', $audio['duration']) : '3:00'; ?></span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="global-player" id="globalPlayer" style="display: none;">
                <div class="player-container">
                    <div class="player-left">
                        <div class="track-info-container">
                            <div class="album-art-placeholder" id="albumArtPlaceholder">
                                <svg fill="currentColor" viewBox="0 0 24 24" width="24" height="24">
                                    <path d="M12 3v10.55c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z"></path>
                                </svg>
                            </div>
                            <div class="now-playing-info">
                                <div class="now-playing-title" id="nowPlayingTitle">Not playing</div>
                                <div class="now-playing-subtitle" id="nowPlayingSubtitle">Select a session</div>
                            </div>
                        </div>
                    </div>
                    
                    <button class="fullscreen-minimize-btn" id="fullscreenMinimizeBtn" style="display: none;" aria-label="Minimize player">
                        <svg fill="currentColor" viewBox="0 0 24 24" width="20" height="20">
                            <path d="M7.41 8.59L12 13.17l4.59-4.58L18 10l-6 6-6-6 1.41-1.41z"></path>
                        </svg>
                    </button>
                    
                    <div class="fullscreen-additional-content" style="display: none;">
                        <div class="fullscreen-description" id="fullscreenDescription">
                            <p class="description-text">Therapeutic frequency session designed to support healing and wellness through precise audio frequencies.</p>
                        </div>
                        
                        <div class="fullscreen-separator">
                            <div class="separator-line"></div>
                            <div class="separator-icon">
                                <svg fill="currentColor" viewBox="0 0 24 24" width="16" height="16">
                                    <path d="M12 3v10.55c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z"></path>
                                </svg>
                            </div>
                            <div class="separator-line"></div>
                        </div>
                        
                        <div class="fullscreen-stats-grid">
                            <div class="stats-card">
                                <div class="stats-icon">
                                    <svg fill="currentColor" viewBox="0 0 24 24" width="20" height="20">
                                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm.31-8.86c-1.77-.45-2.34-.94-2.34-1.67 0-.84.79-1.43 2.1-1.43 1.38 0 1.9.66 1.94 1.64h1.71c-.05-1.34-.87-2.57-2.49-2.97V5H10.9v1.69c-1.51.32-2.72 1.3-2.72 2.81 0 1.79 1.49 2.69 3.66 3.21 1.95.46 2.34 1.15 2.34 1.87 0 .53-.39 1.39-2.1 1.39-1.6 0-2.23-.72-2.32-1.64H8.04c.1 1.7 1.36 2.66 2.86 2.97V19h2.34v-1.67c1.52-.29 2.72-1.16 2.72-2.92 0-2.03-1.64-2.77-3.65-3.24z"></path>
                                    </svg>
                                </div>
                                <div class="stats-content">
                                    <div class="stats-value" id="fullscreenFrequency">-</div>
                                    <div class="stats-label">Frequency</div>
                                </div>
                            </div>
                            
                            <div class="stats-card">
                                <div class="stats-icon">
                                    <svg fill="currentColor" viewBox="0 0 24 24" width="20" height="20">
                                        <path d="M15.5 14h-.79l-.28-.27C15.41 12.59 16 11.11 16 9.5 16 5.91 13.09 3 9.5 3S3 5.91 3 9.5 5.91 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"></path>
                                        <path d="M12 10h-2v2H9v-2H7V9h2V7h1v2h2v1z"></path>
                                    </svg>
                                </div>
                                <div class="stats-content">
                                    <div class="stats-value" id="fullscreenDuration">-</div>
                                    <div class="stats-label">Duration</div>
                                </div>
                            </div>
                            
                            <div class="stats-card">
                                <div class="stats-icon">
                                    <svg fill="currentColor" viewBox="0 0 24 24" width="20" height="20">
                                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"></path>
                                    </svg>
                                </div>
                                <div class="stats-content">
                                    <div class="stats-value" id="fullscreenSessionNum">-</div>
                                    <div class="stats-label">Session</div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="fullscreen-waveform">
                            <div class="waveform-label">Audio Visualization</div>
                            <div class="waveform-container" id="waveformContainer">
                                <div class="waveform-bar" style="height: 20%"></div>
                                <div class="waveform-bar" style="height: 45%"></div>
                                <div class="waveform-bar" style="height: 70%"></div>
                                <div class="waveform-bar" style="height: 90%"></div>
                                <div class="waveform-bar active" style="height: 60%"></div>
                                <div class="waveform-bar" style="height: 35%"></div>
                                <div class="waveform-bar" style="height: 80%"></div>
                                <div class="waveform-bar" style="height: 55%"></div>
                                <div class="waveform-bar" style="height: 40%"></div>
                                <div class="waveform-bar" style="height: 65%"></div>
                                <div class="waveform-bar" style="height: 75%"></div>
                                <div class="waveform-bar" style="height: 50%"></div>
                                <div class="waveform-bar" style="height: 30%"></div>
                                <div class="waveform-bar" style="height: 85%"></div>
                                <div class="waveform-bar" style="height: 25%"></div>
                                <div class="waveform-bar" style="height: 65%"></div>
                                <div class="waveform-bar" style="height: 40%"></div>
                                <div class="waveform-bar" style="height: 70%"></div>
                                <div class="waveform-bar" style="height: 55%"></div>
                                <div class="waveform-bar" style="height: 85%"></div>
                                <div class="waveform-bar" style="height: 35%"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="player-center">
                        <div class="player-controls">
                            <button class="control-btn shuffle-btn" id="shuffleBtn" title="Shuffle" disabled>
                                <svg fill="currentColor" viewBox="0 0 24 24" width="18" height="18">
                                    <path d="M10.59 9.17L5.41 4 4 5.41l5.17 5.17 1.42-1.41zM14.5 4l2.04 2.04L4 18.59 5.41 20 17.96 7.46 20 9.5V4h-5.5zm.33 9.41l-1.41 1.41 3.13 3.13L14.5 20H20v-5.5l-2.04 2.04-3.13-3.13z"></path>
                                </svg>
                            </button>
                            
                            <button class="control-btn prev-btn" id="prevBtn" title="Previous" disabled>
                                <svg fill="currentColor" viewBox="0 0 24 24" width="22" height="22">
                                    <path d="M6 6h2v12H6zm3.5 6l8.5 6V6z"></path>
                                </svg>
                            </button>
                            
                            <button class="control-btn play-pause-main" id="mainPlayPause" title="Play/Pause">
                                <svg class="play-main-icon" fill="currentColor" viewBox="0 0 24 24" width="28" height="28">
                                    <path d="M8 5v14l11-7z"></path>
                                </svg>
                                <svg class="pause-main-icon" fill="currentColor" viewBox="0 0 24 24" width="28" height="28" style="display: none;">
                                    <path d="M6 4h4v16H6V4zm8 0h4v16h-4V4z"></path>
                                </svg>
                            </button>
                            
                            <button class="control-btn next-btn" id="nextBtn" title="Next" disabled>
                                <svg fill="currentColor" viewBox="0 0 24 24" width="22" height="22">
                                    <path d="M6 18l8.5-6L6 6v12zM16 6v12h2V6h-2z"></path>
                                </svg>
                            </button>
                            
                            <button class="control-btn repeat-btn" id="repeatBtn" title="Repeat" disabled>
                                <svg fill="currentColor" viewBox="0 0 24 24" width="18" height="18">
                                    <path d="M7 7h10v3l4-4-4-4v3H5v6h2V7zm10 10H7v-3l-4 4 4 4v-3h12v-6h-2v4z"></path>
                                </svg>
                            </button>
                        </div>
                        
                        <div class="player-progress">
                            <span class="progress-time current-time" id="playerCurrentTime">0:00</span>
                            <div class="progress-bar-container">
                                <div class="progress-bar-track"></div>
                                <div class="progress-bar-filled" id="progressBarFilled"></div>
                                <div class="progress-bar-thumb" id="progressBarThumb"></div>
                                <input type="range" class="progress-bar" id="playerProgressBar" min="0" max="100" value="0" aria-label="Progress">
                            </div>
                            <span class="progress-time total-time" id="playerTotalTime">0:00</span>
                        </div>
                    </div>
                    
                    <div class="player-right">
                        <div class="player-actions">
                            <button class="control-btn queue-btn" id="queueBtn" title="Queue" disabled>
                                <svg fill="currentColor" viewBox="0 0 24 24" width="18" height="18">
                                    <path d="M4 6H2v14c0 1.1.9 2 2 2h14v-2H4V6zm16-4H8c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm0 14H8V4h12v12zm-7-1l5-3-5-3v6z"></path>
                                </svg>
                            </button>
                            <div class="volume-control-container">
                                <button class="control-btn volume-btn" id="volumeBtn" title="Volume">
                                    <svg class="volume-icon" fill="currentColor" viewBox="0 0 24 24" width="18" height="18">
                                        <path d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02zM14 3.23v2.06c2.89.86 5 3.54 5 6.71s-2.11 5.85-5 6.71v2.06c4.01-.91 7-4.49 7-8.77s-2.99-7.86-7-8.77z"></path>
                                    </svg>
                                </button>
                                <div class="volume-slider-container">
                                    <input type="range" class="volume-slider" id="volumeSlider" min="0" max="100" value="100" aria-label="Volume">
                                    <div class="volume-slider-track"></div>
                                    <div class="volume-slider-filled" id="volumeSliderFilled"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>

<script>
(function() {
    'use strict';
    
    let currentAudio = null;
    let currentAudioId = null;
    let allAudios = [];
    let currentIndex = -1;
    let isPlaying = false;
    
        const audioCache = new WeakMap();
        const rowCache = new WeakMap();
        
        document.addEventListener('DOMContentLoaded', function() {
        const audioElements = document.querySelectorAll('audio');
        
        allAudios = Array.from(audioElements).map(audio => {
            const dataId = audio.getAttribute('data-audio-id');
            let id = null;
            
            if (dataId) {
                id = parseInt(dataId);
            } else {
                const audioId = audio.id.replace('audio-', '');
                id = parseInt(audioId);
            }
            
            let row = rowCache.get(audio);
            if (!row) {
                row = document.getElementById('row-' + id);
                if (row) rowCache.set(audio, row);
            }
            
            const audioData = { 
                id: id, 
                element: audio, 
                row: row
            };
            audioCache.set(audio, audioData);
            return audioData;
        }).filter(a => !isNaN(a.id) && a.id > 0);
        
        allAudios.sort((a, b) => a.id - b.id);
        
        function setupRowClick(row) {
            let touchStartTime = 0;
            let touchMoved = false;
            let touchStartY = 0;
            
            row.addEventListener('touchstart', function(e) {
                touchStartTime = Date.now();
                touchMoved = false;
                touchStartY = e.touches[0].clientY;
                this.classList.add('touching');
            }, { passive: true });
            
            row.addEventListener('touchmove', function(e) {
                const touchY = e.touches[0].clientY;
                if (Math.abs(touchY - touchStartY) > 10) {
                    touchMoved = true;
                }
            }, { passive: true });
            
            row.addEventListener('touchend', function(e) {
                this.classList.remove('touching');
                const touchDuration = Date.now() - touchStartTime;
                
                if (!touchMoved && touchDuration < 300) {
                    e.preventDefault();
                    e.stopPropagation();
                    const audioId = parseInt(this.getAttribute('data-audio-id'));
                    if (audioId && !isNaN(audioId)) {
                        playSession(audioId);
                    }
                }
            });
            
            let clickHandled = false;
            let lastClickTime = 0;
            
            row.addEventListener('click', function(e) {
                const now = Date.now();
                if (now - lastClickTime < 300) {
                    return;
                }
                lastClickTime = now;
                
                if (clickHandled) return;
                clickHandled = true;
                
                e.preventDefault();
                e.stopPropagation();
                const audioId = parseInt(this.getAttribute('data-audio-id'));
                if (audioId && !isNaN(audioId)) {
                    playSession(audioId);
                }
                
                setTimeout(() => {
                    clickHandled = false;
                }, 300);
            });
            
            row.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    const audioId = parseInt(this.getAttribute('data-audio-id'));
                    if (audioId && !isNaN(audioId)) {
                        playSession(audioId);
                    }
                }
            });
        }
        
        document.querySelectorAll('.clickable-row').forEach(setupRowClick);
        
        const mainPlayPause = document.getElementById('mainPlayPause');
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        
        function preventDoubleClick(handler) {
            let lastClickTime = 0;
            return function(e) {
                const now = Date.now();
                if (now - lastClickTime < 300) {
                    e.preventDefault();
                    e.stopPropagation();
                    return;
                }
                lastClickTime = now;
                handler(e);
            };
        }
        
        if (mainPlayPause) {
            mainPlayPause.addEventListener('click', preventDoubleClick(togglePlayPause));
            mainPlayPause.addEventListener('touchend', function(e) {
                e.preventDefault();
                e.stopPropagation();
                togglePlayPause();
            }, { passive: false });
        }
        if (prevBtn) {
            prevBtn.addEventListener('click', preventDoubleClick(playPrevious));
            prevBtn.addEventListener('touchend', function(e) {
                e.preventDefault();
                e.stopPropagation();
                playPrevious();
            }, { passive: false });
        }
        if (nextBtn) {
            nextBtn.addEventListener('click', preventDoubleClick(playNext));
            nextBtn.addEventListener('touchend', function(e) {
                e.preventDefault();
                e.stopPropagation();
                playNext();
            }, { passive: false });
        }
        
        const progressBar = document.getElementById('playerProgressBar');
        const progressBarContainer = document.querySelector('.progress-bar-container');
        
        if (progressBar) {
            function updateProgressFromBar(value) {
                if (currentAudio && currentAudio.duration && isFinite(currentAudio.duration)) {
                    const seekTime = (parseFloat(value) / 100) * currentAudio.duration;
                    currentAudio.currentTime = seekTime;
                    updateProgress();
                }
            }
            
            progressBar.addEventListener('input', function() {
                updateProgressFromBar(this.value);
            });
            
            progressBar.addEventListener('change', function() {
                updateProgressFromBar(this.value);
            });
            
            if (progressBarContainer) {
                progressBarContainer.addEventListener('touchstart', function(e) {
                    if (!currentAudio) return;
                    const rect = this.getBoundingClientRect();
                    const x = e.touches[0].clientX - rect.left;
                    const percent = Math.max(0, Math.min(100, (x / rect.width) * 100));
                    progressBar.value = percent;
                    updateProgressFromBar(percent);
                }, { passive: true });
            }
        }
        
        const volumeSlider = document.getElementById('volumeSlider');
        const volumeSliderFilled = document.getElementById('volumeSliderFilled');
        const volumeContainer = document.querySelector('.volume-control-container');
        
        if (volumeSlider) {
            function updateVolume(value) {
                const volume = parseFloat(value) / 100;
                if (currentAudio) {
                    currentAudio.volume = volume;
                }
                if (volumeSliderFilled) {
                    volumeSliderFilled.style.width = value + '%';
                }
            }
            
            volumeSlider.addEventListener('input', function() {
                updateVolume(this.value);
            });
            
            if (volumeSliderFilled) {
                volumeSliderFilled.style.width = volumeSlider.value + '%';
            }
            
            if (volumeContainer && volumeSlider) {
                volumeSlider.addEventListener('touchstart', function(e) {
                    e.stopPropagation();
                }, { passive: true });
            }
        }
        
        if (currentAudio && volumeSlider) {
            currentAudio.volume = volumeSlider.value / 100;
        }
        
        setupAudioListeners();
        
        const albumArt = document.getElementById('albumArtPlaceholder');
        const nowPlayingTitle = document.getElementById('nowPlayingTitle');
        const globalPlayer = document.getElementById('globalPlayer');
        const fullscreenMinimizeBtn = document.getElementById('fullscreenMinimizeBtn');
        
        function openFullscreenPlayer() {
            if (!globalPlayer) return;
            
            const navMenu = document.getElementById('navMenu');
            const menuOverlay = document.querySelector('.menu-overlay');
            const hamburger = document.getElementById('hamburger');
            if (navMenu && navMenu.classList.contains('active')) {
                navMenu.classList.remove('active');
            }
            if (menuOverlay && menuOverlay.classList.contains('active')) {
                menuOverlay.classList.remove('active');
            }
            if (hamburger && hamburger.classList.contains('active')) {
                hamburger.classList.remove('active');
            }
            
            if (navMenu) navMenu.style.zIndex = '1';
            if (menuOverlay) menuOverlay.style.zIndex = '1';
            const navbar = document.querySelector('.navbar');
            if (navbar) navbar.style.zIndex = '1';
            
            if (globalPlayer.parentNode !== document.body) {
                document.body.appendChild(globalPlayer);
            } else {
                document.body.appendChild(globalPlayer);
            }
            
            if (globalPlayer.style.display === 'none') {
                globalPlayer.style.display = 'block';
            }
            
            requestAnimationFrame(() => {
                globalPlayer.offsetHeight;
                
                globalPlayer.classList.add('fullscreen');
                globalPlayer.style.cssText = 'position: fixed !important; top: 0 !important; left: 0 !important; right: 0 !important; bottom: 0 !important; width: 100vw !important; height: 100vh !important; max-width: 100vw !important; max-height: 100vh !important; z-index: 999999 !important; margin: 0 !important; padding: 0 !important;';
                
                if (fullscreenMinimizeBtn) {
                    fullscreenMinimizeBtn.style.cssText = 'display: flex !important; position: fixed !important; z-index: 1000000 !important;';
                }
                
                document.body.style.overflow = 'hidden';
                
                requestAnimationFrame(() => {
                    globalPlayer.style.zIndex = '999999';
                    if (fullscreenMinimizeBtn) {
                        fullscreenMinimizeBtn.style.zIndex = '1000000';
                    }
                });
            });
        }
        
        function minimizeFullscreenPlayer() {
            if (!globalPlayer) return;
            
            globalPlayer.classList.remove('fullscreen');
            globalPlayer.style.zIndex = '';
            globalPlayer.style.position = '';
            globalPlayer.style.top = '';
            globalPlayer.style.left = '';
            globalPlayer.style.right = '';
            globalPlayer.style.bottom = '';
            globalPlayer.style.width = '';
            globalPlayer.style.height = '';
            
            if (fullscreenMinimizeBtn) {
                fullscreenMinimizeBtn.style.display = 'none';
                fullscreenMinimizeBtn.style.zIndex = '';
            }
            
            document.body.style.overflow = '';
            
            setTimeout(() => {
                if (globalPlayer) {
                    globalPlayer.scrollIntoView({ behavior: 'smooth', block: 'end' });
                }
            }, 100);
        }
        
        if (albumArt) {
            albumArt.addEventListener('click', preventDoubleClick(openFullscreenPlayer));
            albumArt.addEventListener('touchend', function(e) {
                e.preventDefault();
                e.stopPropagation();
                openFullscreenPlayer();
            }, { passive: false });
        }
        
        if (nowPlayingTitle) {
            nowPlayingTitle.addEventListener('click', preventDoubleClick(openFullscreenPlayer));
            nowPlayingTitle.addEventListener('touchend', function(e) {
                e.preventDefault();
                e.stopPropagation();
                openFullscreenPlayer();
            }, { passive: false });
        }
        
        if (fullscreenMinimizeBtn) {
            fullscreenMinimizeBtn.addEventListener('click', preventDoubleClick(minimizeFullscreenPlayer));
            fullscreenMinimizeBtn.addEventListener('touchend', function(e) {
                e.preventDefault();
                e.stopPropagation();
                minimizeFullscreenPlayer();
            }, { passive: false });
        }
        
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && globalPlayer && globalPlayer.classList.contains('fullscreen')) {
                minimizeFullscreenPlayer();
            }
        });
        
        let touchStartY = 0;
        let touchEndY = 0;
        
        if (globalPlayer) {
            globalPlayer.addEventListener('touchstart', function(e) {
                touchStartY = e.changedTouches[0].screenY;
            }, { passive: true });
            
            globalPlayer.addEventListener('touchend', function(e) {
                touchEndY = e.changedTouches[0].screenY;
                const swipeDistance = touchStartY - touchEndY;
                
                if (swipeDistance < -100 && touchStartY < window.innerHeight * 0.2 && globalPlayer.classList.contains('fullscreen')) {
                    minimizeFullscreenPlayer();
                }
            }, { passive: true });
        }
    });
    
    function playSession(audioId) {
        if (!audioId || isNaN(audioId)) {
            return;
        }
        
        const audioData = allAudios.find(a => a.id === audioId || a.id === parseInt(audioId));
        if (!audioData || !audioData.element) {
            return;
        }
        
        const newAudio = audioData.element;
        const sources = newAudio.querySelectorAll('source');
        
        if (!sources || sources.length === 0) {
            return;
        }
        
        if (currentAudio && currentAudio !== newAudio) {
            try {
                currentAudio.pause();
                currentAudio.currentTime = 0;
                if (currentAudio.dataset) {
                    delete currentAudio.dataset.errorShown;
                }
            } catch (e) {}
        }
        
        currentAudio = newAudio;
        currentAudioId = audioId;
        currentIndex = allAudios.findIndex(a => a.id === audioId || a.id === parseInt(audioId));
        
        if (currentIndex === -1) {
            return;
        }
        
        updatePlayerUI();
        showPlayer();
        
        isPlaying = false;
        updatePlayPauseButtons();
        
        let timeoutId = null;
        let loadHandlersAdded = false;
        
        function attemptPlay() {
            if (!currentAudio || currentAudio !== newAudio) {
                return;
            }
            
            try {
                if (timeoutId) {
                    clearTimeout(timeoutId);
                    timeoutId = null;
                }
                
                const readyState = currentAudio.readyState;
                if (readyState >= 2) {
                    const playPromise = currentAudio.play();
                    
                    if (playPromise !== undefined) {
                        playPromise.then(() => {
                            if (currentAudio && currentAudio === newAudio) {
                                isPlaying = true;
                                updatePlayPauseButtons();
                                updatePlayerUI();
                                if (currentAudio.dataset) {
                                    delete currentAudio.dataset.errorShown;
                                }
                                if (timeoutId) {
                                    clearTimeout(timeoutId);
                                    timeoutId = null;
                                }
                            }
                        }).catch(err => {
                            if (currentAudio && currentAudio === newAudio) {
                                isPlaying = false;
                                updatePlayPauseButtons();
                                
                                if (!currentAudio.dataset.errorShown) {
                                    let errorMsg = 'Unable to play audio. ';
                                    if (err.name === 'NotAllowedError') {
                                        errorMsg = 'Please tap the play button first, then try again.';
                                    } else if (err.name === 'NotSupportedError') {
                                        errorMsg = 'Audio format not supported. Please check the file.';
                                    } else if (err.message && err.message.includes('404')) {
                                        errorMsg = 'Audio file not found. The file may have been moved or deleted.';
                                    } else {
                                        errorMsg += 'The file may not exist or is corrupted.';
                                    }
                                    
                                    alert(errorMsg);
                                    currentAudio.dataset.errorShown = 'true';
                                }
                            }
                        });
                    } else {
                        if (currentAudio && currentAudio === newAudio) {
                            isPlaying = true;
                            updatePlayPauseButtons();
                            updatePlayerUI();
                        }
                        }
                    } else {
                        if (!loadHandlersAdded) {
                        const loadHandler = function(event) {
                            if (currentAudio && currentAudio === newAudio && currentAudio.readyState >= 2) {
                                attemptPlay();
                            }
                        };
                        
                        currentAudio.addEventListener('canplay', loadHandler, { once: true });
                        currentAudio.addEventListener('canplaythrough', loadHandler, { once: true });
                        currentAudio.addEventListener('loadeddata', loadHandler, { once: true });
                        currentAudio.addEventListener('loadedmetadata', loadHandler, { once: true });
                        
                        loadHandlersAdded = true;
                        
                        timeoutId = setTimeout(() => {
                            if (!isPlaying && currentAudio && currentAudio === newAudio) {
                                if (currentAudio.error) {
                                    if (!currentAudio.dataset.errorShown) {
                                        const firstSource = currentAudio.querySelector('source');
                                        const sourceUrl = firstSource ? firstSource.src : 'unknown';
                                        
                                        let errorMsg = 'Audio file failed to load after 15 seconds.';
                                        if (currentAudio.error.code === currentAudio.error.MEDIA_ERR_SRC_NOT_SUPPORTED) {
                                            errorMsg = 'Audio file not found or format not supported.\nTried: ' + sourceUrl;
                                        } else if (currentAudio.error.code === currentAudio.error.MEDIA_ERR_NETWORK) {
                                            errorMsg = 'Network error loading audio file.\nPlease check your connection.';
                                        }
                                        
                                        alert(errorMsg);
                                        currentAudio.dataset.errorShown = 'true';
                                    }
                                }
                            }
                        }, 15000);
                    }
                }
            } catch (err) {
                if (currentAudio && !currentAudio.dataset.errorShown) {
                    alert('Error loading audio file: ' + err.message);
                    currentAudio.dataset.errorShown = 'true';
                }
            }
        }
        
        try {
            if (currentAudio.dataset) {
                delete currentAudio.dataset.errorShown;
            }
            loadHandlersAdded = false;
            
            currentAudio.preload = 'none';
            
            try {
                currentAudio.load();
            } catch (loadErr) {}
            
            if (currentAudio.readyState >= 2) {
                attemptPlay();
            } else {
                setTimeout(() => {
                    if (currentAudio && currentAudio === newAudio) {
                        attemptPlay();
                    }
                }, 300);
            }
            
        } catch (err) {
            if (!currentAudio.dataset || !currentAudio.dataset.errorShown) {
                alert('Error loading audio file: ' + err.message);
                if (currentAudio.dataset) {
                    currentAudio.dataset.errorShown = 'true';
                }
            }
        }
    }
    
    function togglePlayPause() {
        if (!currentAudio) return;
        
        if (isPlaying) {
            pauseCurrent();
        } else {
            const playPromise = currentAudio.play();
            if (playPromise !== undefined) {
                playPromise.then(() => {
                    isPlaying = true;
                    updatePlayPauseButtons();
                    startProgressUpdate();
                }).catch(err => {
                    isPlaying = false;
                    updatePlayPauseButtons();
                    stopProgressUpdate();
                });
            } else {
                isPlaying = true;
                updatePlayPauseButtons();
                startProgressUpdate();
            }
        }
    }
    
    function playPrevious() {
        if (currentIndex <= 0) return;
        playSession(allAudios[currentIndex - 1].id);
    }
    
    function playNext() {
        if (currentIndex >= allAudios.length - 1) return;
        playSession(allAudios[currentIndex + 1].id);
    }
    
    function pauseCurrent() {
        if (currentAudio) {
            currentAudio.pause();
            currentAudio.currentTime = 0;
        }
        isPlaying = false;
        updatePlayPauseButtons();
        stopProgressUpdate();
    }
    
    function updatePlayerUI() {
        if (!currentAudio || !currentAudioId) return;
        
        const row = document.getElementById('row-' + currentAudioId);
        if (!row) {
            return;
        }
        
        const titleCell = row.querySelector('.session-title');
        const freqCell = row.querySelector('.frequency-badge');
        
        const nowPlayingTitle = document.getElementById('nowPlayingTitle');
        const nowPlayingSubtitle = document.getElementById('nowPlayingSubtitle');
        
        if (nowPlayingTitle) {
            const titleText = titleCell ? titleCell.textContent.trim() : 'Unknown';
            nowPlayingTitle.textContent = titleText;
            
            nowPlayingTitle.classList.remove('scroll', 'marquee');
            
            setTimeout(() => {
                const titleElement = nowPlayingTitle;
                const containerElement = titleElement.parentElement;
                
                if (titleElement && containerElement) {
                    const titleWidth = titleElement.scrollWidth;
                    const containerWidth = containerElement.offsetWidth;
                    
                    if (titleWidth > containerWidth - 5) {
                        titleElement.style.setProperty('--title-container-width', containerWidth + 'px');
                        titleElement.classList.add('marquee');
                    }
                }
            }, 100);
        }
        if (nowPlayingSubtitle) {
            nowPlayingSubtitle.textContent = freqCell ? freqCell.textContent.trim() : '';
        }
        
        const fullscreenFrequency = document.getElementById('fullscreenFrequency');
        const fullscreenDuration = document.getElementById('fullscreenDuration');
        const fullscreenSessionNum = document.getElementById('fullscreenSessionNum');
        const fullscreenDescription = document.getElementById('fullscreenDescription');
        
        if (freqCell && fullscreenFrequency) {
            fullscreenFrequency.textContent = freqCell.textContent || '-';
        }
        
        if (currentAudio && fullscreenDuration) {
            const duration = currentAudio.duration || 0;
            const minutes = Math.floor(duration / 60);
            const seconds = Math.floor(duration % 60);
            fullscreenDuration.textContent = `${minutes}:${seconds.toString().padStart(2, '0')}`;
        }
        
        if (row && fullscreenSessionNum) {
            const sessionNum = row.querySelector('.row-number') || row.querySelector('.session-number');
            if (sessionNum) {
                fullscreenSessionNum.textContent = sessionNum.textContent || '-';
            }
        }
        
        if (row && fullscreenDescription) {
            const descCell = row.querySelector('.session-description');
            if (descCell) {
                const descText = descCell.textContent.trim();
                const descParagraph = fullscreenDescription.querySelector('.description-text');
                if (descParagraph) {
                    descParagraph.textContent = descText || 'Therapeutic frequency session designed to support healing and wellness through precise audio frequencies.';
                }
            }
        }
        
        document.querySelectorAll('.session-row, .session-card').forEach(r => {
            r.classList.remove('active');
            r.classList.remove('playing');
        });
        
        const desktopRow = document.getElementById('row-desktop-' + currentAudioId);
        
        if (row) {
            row.classList.add('active');
            if (isPlaying) {
                row.classList.add('playing');
            }
        }
        if (desktopRow) {
            desktopRow.classList.add('active');
            if (isPlaying) {
                desktopRow.classList.add('playing');
            }
        }
        
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        if (prevBtn) prevBtn.disabled = currentIndex <= 0;
        if (nextBtn) nextBtn.disabled = currentIndex >= allAudios.length - 1;
    }
    
    function updatePlayPauseButtons() {
        const mainBtn = document.getElementById('mainPlayPause');
        if (!mainBtn) return;
        
        const playIcon = mainBtn.querySelector('.play-main-icon');
        const pauseIcon = mainBtn.querySelector('.pause-main-icon');
        
        if (playIcon) playIcon.style.display = isPlaying ? 'none' : 'block';
        if (pauseIcon) pauseIcon.style.display = isPlaying ? 'block' : 'none';
        
        if (currentAudioId) {
            const row = document.getElementById('row-' + currentAudioId);
            const desktopRow = document.getElementById('row-desktop-' + currentAudioId);
            
            [row, desktopRow].forEach(r => {
                if (r) {
                    if (isPlaying) {
                        r.classList.add('playing');
                    } else {
                        r.classList.remove('playing');
                    }
                }
            });
        }
    }
    
    function showPlayer() {
        const player = document.getElementById('globalPlayer');
        if (!player) return;
        
        player.style.display = 'block';
        if (window.innerWidth <= 768) {
            setTimeout(() => {
                player.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }, 100);
        }
    }
    
    function setupAudioListeners() {
        allAudios.forEach(audioData => {
            const audio = audioData.element;
            
            function checkAudioError() {
                const error = audio.error;
                if (error && audio === currentAudio && !audio.dataset.errorShown) {
                    
                    let errorMsg = 'Error loading audio file. ';
                    
                    switch(error.code) {
                        case error.MEDIA_ERR_ABORTED:
                            errorMsg = 'Audio loading was aborted. Please try again.';
                            break;
                        case error.MEDIA_ERR_NETWORK:
                            errorMsg = 'Network error while loading audio. Please check your connection.';
                            break;
                        case error.MEDIA_ERR_DECODE:
                            errorMsg = 'Audio file format error. The file may be corrupted.';
                            break;
                        case error.MEDIA_ERR_SRC_NOT_SUPPORTED:
                            errorMsg = 'Audio format not supported or file not found.';
                            
                            const sources = audio.querySelectorAll('source');
                            if (sources.length > 0) {
                                errorMsg += '\n\nTried sources:\n';
                                Array.from(sources).slice(0, 3).forEach((src, idx) => {
                                    errorMsg += (idx + 1) + '. ' + src.src + '\n';
                                });
                                errorMsg += '\nPlease verify the files exist at these paths.';
                            }
                            break;
                        default:
                            errorMsg = 'Unknown error loading audio file (code: ' + error.code + ').';
                    }
                    
                    alert(errorMsg);
                    audio.dataset.errorShown = 'true';
                    
                    if (audio === currentAudio) {
                        isPlaying = false;
                        updatePlayPauseButtons();
                    }
                }
            }
            
            let errorCheckCount = 0;
            const maxErrorChecks = 20;
            let errorCheckInterval = setInterval(() => {
                errorCheckCount++;
                checkAudioError();
                if (errorCheckCount >= maxErrorChecks) {
                    clearInterval(errorCheckInterval);
                    errorCheckInterval = null;
                }
            }, 500);
            
            audio.addEventListener('error', checkAudioError, { once: false });
            
            audio.addEventListener('loadedmetadata', function() {
                if (audio === currentAudio) {
                    updateProgress();
                }
            });
            
            audio.addEventListener('canplay', function() {
                if (audio === currentAudio) {
                    if (!isPlaying && audio.readyState >= 2) {
                        updateProgress();
                    }
                }
            });
            
            audio.addEventListener('canplaythrough', function() {
                if (audio === currentAudio) {
                    updateProgress();
                }
            });
            
            let lastUpdateTime = 0;
            audio.addEventListener('timeupdate', function() {
                if (audio === currentAudio) {
                    const now = Date.now();
                    if (now - lastUpdateTime >= 100) {
                        lastUpdateTime = now;
                        requestAnimationFrame(updateProgress);
                    }
                }
            });
            
            audio.addEventListener('ended', function() {
                if (audio === currentAudio) {
                    if (currentIndex < allAudios.length - 1) {
                        playNext();
                    } else {
                        pauseCurrent();
                        updateProgress();
                    }
                }
            });
        });
    }
    
    const progressElements = {
        bar: null,
        filled: null,
        thumb: null,
        currentTime: null,
        totalTime: null
    };
    
    function getProgressElement(id) {
        const map = {
            bar: 'playerProgressBar',
            filled: 'progressBarFilled',
            thumb: 'progressBarThumb',
            currentTime: 'playerCurrentTime',
            totalTime: 'playerTotalTime'
        };
        if (!progressElements[id]) {
            progressElements[id] = document.getElementById(map[id]);
        }
        return progressElements[id];
    }
    
    function updateProgress() {
        if (!currentAudio || !currentAudio.duration || !isFinite(currentAudio.duration)) return;
        
        const progress = (currentAudio.currentTime / currentAudio.duration) * 100;
        const progressBar = getProgressElement('bar');
        const progressBarFilled = getProgressElement('filled');
        const progressBarThumb = getProgressElement('thumb');
        const currentTimeEl = getProgressElement('currentTime');
        const totalTimeEl = getProgressElement('totalTime');
        
        if (progressBar) progressBar.value = progress;
        if (progressBarFilled) progressBarFilled.style.width = progress + '%';
        if (progressBarThumb) progressBarThumb.style.left = progress + '%';
        if (currentTimeEl) currentTimeEl.textContent = formatTime(currentAudio.currentTime);
        if (totalTimeEl) totalTimeEl.textContent = formatTime(currentAudio.duration);
    }
    
    function formatTime(seconds) {
        if (!isFinite(seconds)) return '0:00';
        const mins = Math.floor(seconds / 60);
        const secs = Math.floor(seconds % 60);
        return mins + ':' + (secs < 10 ? '0' : '') + secs;
    }
    
    let progressInterval = null;
    function startProgressUpdate() {
        if (progressInterval) return;
        progressInterval = setInterval(function() {
            if (isPlaying && currentAudio) {
                requestAnimationFrame(updateProgress);
            } else {
                clearInterval(progressInterval);
                progressInterval = null;
            }
        }, 100);
    }
    
    function stopProgressUpdate() {
        if (progressInterval) {
            clearInterval(progressInterval);
            progressInterval = null;
        }
    }
    
    document.addEventListener('visibilitychange', function() {
        if (document.hidden) {
            stopProgressUpdate();
        } else if (isPlaying) {
            startProgressUpdate();
        }
    });
    
    if (isPlaying) {
        startProgressUpdate();
    }
})();
</script>

<?php include 'includes/footer.php'; ?>
