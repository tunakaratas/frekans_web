<?php
require_once 'config/config.php';
require_once 'includes/language.php';

$db = new Database();
$currentLang = $language->getCurrentLanguage();
$diseases = $db->getAllDiseases($currentLang);

$pdo = $db->getConnection();
$sessionCounts = [];
foreach ($diseases as $disease) {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM audio_files WHERE disease_id = ?");
    $stmt->execute([$disease['id']]);
    $sessionCounts[$disease['id']] = $stmt->fetchColumn();
}

include 'includes/header.php';
?>

<main class="main-content">
    <div class="container">
        <div class="page-header">
            <div>
                <h1 class="page-title"><?php echo $language->get('diseases.title', 'Diseases'); ?></h1>
                <p class="page-subtitle"><?php echo $language->get('diseases.subtitle', 'Browse and select a disease to access therapeutic frequency sessions'); ?></p>
            </div>
        </div>
        
        <?php if (empty($diseases)): ?>
            <div class="no-content">
                <p><?php echo $language->get('diseases.no_diseases', 'No diseases found.'); ?></p>
            </div>
        <?php else: ?>
            <div class="disease-list-container">
                <div class="search-filter-bar">
                    <div class="search-box">
                        <svg class="search-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        <input type="text" id="diseaseSearch" placeholder="<?php echo $language->get('diseases.search_placeholder', 'Search diseases...'); ?>" class="search-input">
                        <button class="clear-search" id="clearSearch" style="display: none;">×</button>
                    </div>
                </div>
                
                <div class="diseases-card-list" id="diseasesCardList">
                    <?php $index = 1; foreach ($diseases as $disease): 
                        $sessionCount = $sessionCounts[$disease['id']] ?? 0;
                    ?>
                        <div class="disease-card clickable-disease-row" 
                            data-name="<?php echo strtolower(htmlspecialchars($disease['name'] ?? $disease['name_en'])); ?>" 
                            data-description="<?php echo strtolower(htmlspecialchars($disease['description'] ?? $disease['description_en'] ?? '')); ?>"
                            data-disease-id="<?php echo (int)$disease['id']; ?>"
                            role="button"
                            tabindex="0">
                            <div class="disease-card-header">
                                <div class="disease-card-number">
                                    <span class="row-number"><?php echo $index++; ?></span>
                                </div>
                                <div class="disease-card-icon">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="24" height="24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                    </svg>
                                </div>
                                <div class="disease-card-info">
                                    <div class="disease-card-name">
                                        <?php echo htmlspecialchars($disease['name'] ?? $disease['name_en']); ?>
                                    </div>
                                    <?php if (!empty($disease['description'] ?? $disease['description_en'])): ?>
                                        <div class="disease-card-description">
                                            <?php 
                                            $desc = $disease['description'] ?? $disease['description_en'] ?? '';
                                            echo htmlspecialchars(substr($desc, 0, 100)); 
                                            if (strlen($desc) > 100): ?>...<?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="disease-card-arrow">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="disease-card-footer">
                                <div class="disease-stats">
                                    <span class="disease-stat-item">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="16" height="16">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"></path>
                                        </svg>
                                        <span class="disease-stat-label"><?php echo $language->get('disease.sessions', 'Sessions'); ?></span>
                                        <span class="disease-stat-value"><?php echo $sessionCount; ?></span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="disease-table-desktop-wrapper">
                    <div class="disease-table-wrapper">
                        <table class="disease-table" id="diseaseTable">
                            <thead>
                                <tr>
                                    <th class="col-number">#</th>
                                    <th class="col-name"><?php echo $language->get('diseases.name', 'Disease Name'); ?></th>
                                    <th class="col-description"><?php echo $language->get('diseases.description', 'Description'); ?></th>
                                    <th class="col-sessions"><?php echo $language->get('disease.sessions', 'Sessions'); ?></th>
                                </tr>
                            </thead>
                            <tbody id="diseaseTableBody">
                                <?php $index = 1; foreach ($diseases as $disease): ?>
                                    <?php 
                                    $sessionCount = $sessionCounts[$disease['id']] ?? 0;
                                    ?>
                                    <tr class="disease-row clickable-disease-row" 
                                        data-name="<?php echo strtolower(htmlspecialchars($disease['name'] ?? $disease['name_en'])); ?>" 
                                        data-description="<?php echo strtolower(htmlspecialchars($disease['description'] ?? $disease['description_en'] ?? '')); ?>"
                                        data-disease-id="<?php echo (int)$disease['id']; ?>"
                                        tabindex="0"
                                        role="link">
                                        <td class="col-number"><?php echo $index++; ?></td>
                                        <td class="col-name">
                                            <div class="disease-name-cell">
                                                <div class="disease-name-with-icon">
                                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="18" height="18">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                                    </svg>
                                                    <strong><?php echo htmlspecialchars($disease['name'] ?? $disease['name_en']); ?></strong>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="col-description">
                                            <span class="description-text"><?php echo htmlspecialchars($disease['description'] ?? $disease['description_en'] ?? $language->get('diseases.no_description', 'Açıklama mevcut değil')); ?></span>
                                        </td>
                                        <td class="col-sessions">
                                            <span class="session-count-badge"><?php echo $sessionCount . ' ' . $language->get('disease.sessions', 'Sessions'); ?></span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <div class="no-results" id="noResults" style="display: none;">
                    <p><?php echo $language->get('diseases.no_results', 'No diseases found matching your search.'); ?></p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('diseaseSearch');
    const clearBtn = document.getElementById('clearSearch');
    const tableBody = document.getElementById('diseaseTableBody');
    const rows = Array.from(tableBody.querySelectorAll('.disease-row'));
    const noResults = document.getElementById('noResults');
    const tableWrapper = document.querySelector('.disease-table-wrapper');
    
    const cards = Array.from(document.querySelectorAll('.disease-card'));
    const cardList = document.getElementById('diseasesCardList');
    
    function filterTable() {
        const searchTerm = searchInput.value.toLowerCase().trim();
        
        if (searchTerm === '') {
            clearBtn.style.display = 'none';
            requestAnimationFrame(() => {
                rows.forEach(row => row.style.display = '');
                cards.forEach(card => card.style.display = '');
                noResults.style.display = 'none';
                if (tableWrapper) tableWrapper.style.display = 'block';
                if (cardList) cardList.style.display = 'flex';
            });
            return;
        }
        
        clearBtn.style.display = 'block';
        
        requestAnimationFrame(() => {
            let visibleCount = 0;
            
            rows.forEach(row => {
                const name = row.getAttribute('data-name');
                const description = row.getAttribute('data-description');
                
                if (name.includes(searchTerm) || description.includes(searchTerm)) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });
            
            cards.forEach(card => {
                const name = card.getAttribute('data-name');
                const description = card.getAttribute('data-description');
                
                if (name.includes(searchTerm) || description.includes(searchTerm)) {
                    card.style.display = '';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });
            
            if (visibleCount === 0) {
                noResults.style.display = 'block';
                if (tableWrapper) tableWrapper.style.display = 'none';
                if (cardList) cardList.style.display = 'none';
            } else {
                noResults.style.display = 'none';
                if (tableWrapper) tableWrapper.style.display = 'block';
                if (cardList) cardList.style.display = 'flex';
            }
        });
    }
    
    let filterTimeout;
    let isFiltering = false;
    
    searchInput.addEventListener('input', function() {
        clearTimeout(filterTimeout);
        if (isFiltering) return;
        
        filterTimeout = setTimeout(() => {
            isFiltering = true;
            requestAnimationFrame(() => {
                filterTable();
                isFiltering = false;
            });
        }, 150);
    }, { passive: true });
    
    clearBtn.addEventListener('click', function() {
        searchInput.value = '';
        filterTable();
        searchInput.focus();
    });
    
    searchInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
        }
    });
    
    function handleDiseaseClick(e) {
        const row = e.currentTarget;
        const diseaseId = row.getAttribute('data-disease-id');
        if (diseaseId) {
            window.location.href = 'disease.php?id=' + diseaseId;
        }
    }
    
    function setupDiseaseRowClick(row) {
        let clickHandled = false;
        let touchStartTime = 0;
        let touchMoved = false;
        
        row.addEventListener('touchstart', function(e) {
            touchStartTime = Date.now();
            touchMoved = false;
        }, { passive: true });
        
        row.addEventListener('touchmove', function() {
            touchMoved = true;
        }, { passive: true });
        
        row.addEventListener('touchend', function(e) {
            if (!touchMoved && (Date.now() - touchStartTime) < 300) {
                e.preventDefault();
                if (!clickHandled) {
                    clickHandled = true;
                    handleDiseaseClick(e);
                    setTimeout(() => { clickHandled = false; }, 300);
                }
            }
        }, { passive: false });
        
        row.addEventListener('click', function(e) {
            if (!clickHandled) {
                clickHandled = true;
                handleDiseaseClick(e);
                setTimeout(() => { clickHandled = false; }, 300);
            }
        });
        
        row.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                handleDiseaseClick(e);
            }
        });
    }
    
    document.querySelectorAll('.clickable-disease-row').forEach(setupDiseaseRowClick);
});
</script>

<?php include 'includes/footer.php'; ?>

