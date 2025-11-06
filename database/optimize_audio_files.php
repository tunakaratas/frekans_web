<?php
header('Content-Type: text/html; charset=utf-8');
echo "<!DOCTYPE html><html><head><meta charset='utf-8'><title>Optimizing Audio Files</title>";
echo "<style>body{font-family:monospace;padding:20px;background:#f5f5f5;} .success{color:green;} .error{color:red;} .info{color:blue;}</style></head><body>";
echo "<h2>Optimizing Audio Files</h2>";
echo "<p style='color:#666;'>Keeping 6 audio files and distributing them to all diseases...</p><pre>";

require_once __DIR__ . '/../config/config.php';

try {
    $db = new Database();
    $pdo = $db->getConnection();
    
    $pdo->exec("PRAGMA journal_mode=WAL");
    $pdo->exec("PRAGMA synchronous=NORMAL");
    
    $audioDir = __DIR__ . '/../assets/audio/';
    $keepFiles = [
        'frequency_session_01.wav',
        'frequency_session_02.wav',
        'frequency_session_03.wav',
        'frequency_session_04.wav',
        'frequency_session_05.wav',
        'frequency_session_06.wav'
    ];
    
    echo "=== Step 1: Deleting unnecessary audio files ===\n\n";
    
    $allFiles = glob($audioDir . '*.wav');
    $deletedCount = 0;
    $deletedSize = 0;
    
    foreach ($allFiles as $file) {
        $filename = basename($file);
        if (!in_array($filename, $keepFiles)) {
            $size = filesize($file);
            if (unlink($file)) {
                $deletedCount++;
                $deletedSize += $size;
                echo "✓ Deleted: {$filename} (" . round($size / 1024 / 1024, 2) . " MB)\n";
            } else {
                echo "✗ Failed to delete: {$filename}\n";
            }
        }
    }
    
    echo "\nDeleted {$deletedCount} files (" . round($deletedSize / 1024 / 1024, 2) . " MB)\n\n";
    
    echo "=== Step 2: Updating database ===\n\n";
    
    $pdo->beginTransaction();
    
    echo "Clearing existing audio file records...\n";
    $pdo->exec("DELETE FROM audio_files");
    echo "✓ Cleared audio_files table\n\n";
    
    $diseases = $pdo->query("SELECT id, name_en FROM diseases ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);
    $totalDiseases = count($diseases);
    
    echo "Found {$totalDiseases} diseases\n";
    echo "Will assign 6 audio files to each disease\n\n";
    
    $frequencies = [100, 250, 500, 1000, 2500, 5000];
    $durations = [180, 180, 180, 180, 180, 180];
    $titles = [
        'Session 1',
        'Session 2',
        'Session 3',
        'Session 4',
        'Session 5',
        'Session 6'
    ];
    
    $insertStmt = $pdo->prepare("INSERT INTO audio_files (disease_id, title_en, file_path, duration, frequency_hz, description_en) VALUES (?, ?, ?, ?, ?, ?)");
    
    $totalInserted = 0;
    
    foreach ($diseases as $disease) {
        $diseaseId = $disease['id'];
        $diseaseName = $disease['name_en'];
        
        for ($i = 0; $i < 6; $i++) {
            $filePath = '/frekans_web/assets/audio/' . $keepFiles[$i];
            $title = $titles[$i];
            $frequency = $frequencies[$i];
            $duration = $durations[$i];
            $description = "Therapeutic frequency session " . ($i + 1) . " for " . $diseaseName;
            
            try {
                $insertStmt->execute([
                    $diseaseId,
                    $title,
                    $filePath,
                    $duration,
                    $frequency,
                    $description
                ]);
                $totalInserted++;
            } catch (Exception $e) {
                echo "✗ Error inserting for {$diseaseName}: " . $e->getMessage() . "\n";
            }
        }
        
        echo "✓ Assigned 6 files to: {$diseaseName}\n";
    }
    
    $pdo->commit();
    
    $remainingSize = 0;
    foreach ($keepFiles as $file) {
        $filePath = $audioDir . $file;
        if (file_exists($filePath)) {
            $remainingSize += filesize($filePath);
        }
    }
    
    echo "\n" . str_repeat("=", 50) . "\n";
    echo "✅ SUMMARY\n";
    echo str_repeat("=", 50) . "\n";
    echo "Files kept: " . count($keepFiles) . "\n";
    echo "Files deleted: {$deletedCount}\n";
    echo "Space freed: " . round($deletedSize / 1024 / 1024, 2) . " MB\n";
    echo "Remaining size: " . round($remainingSize / 1024 / 1024, 2) . " MB\n";
    echo "Total assignments: {$totalInserted}\n";
    echo "Diseases: {$totalDiseases}\n";
    echo "\n✅ Optimization completed successfully!\n";
    echo "</pre>";
    echo "<p><a href='../index.php' style='padding:10px 20px;background:#2563eb;color:white;text-decoration:none;border-radius:5px;'>← Back to Home</a></p>";
    echo "</body></html>";
    
} catch (Exception $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    echo "❌ ERROR: " . $e->getMessage() . "\n";
    echo "Trace:\n" . $e->getTraceAsString() . "\n";
    echo "</pre>";
    echo "</body></html>";
}
?>

