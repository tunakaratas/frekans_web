<footer class="footer">
    <div class="footer-container">
        <p>&copy; <?php echo date('Y'); ?> <?php echo $language->get('site.name', 'Frequency Healing'); ?>. <?php echo $language->get('footer.rights', 'All rights reserved.'); ?></p>
    </div>
</footer>
<script src="/frekans_web/assets/js/main.js" defer></script>
<script>
if ('serviceWorker' in navigator) {
    window.addEventListener('load', function() {
        navigator.serviceWorker.register('/frekans_web/sw.js', {
            scope: '/frekans_web/'
        }).then(function(registration) {
            registration.addEventListener('updatefound', function() {
                const newWorker = registration.installing;
                newWorker.addEventListener('statechange', function() {
                    if (newWorker.state === 'installed' && navigator.serviceWorker.controller) {
                        if (confirm('Yeni versiyon mevcut. Yenilemek ister misiniz?')) {
                            newWorker.postMessage({ type: 'SKIP_WAITING' });
                            window.location.reload();
                        }
                    }
                });
            });
        }).catch(function(error) {});
        
        let refreshing = false;
        navigator.serviceWorker.addEventListener('controllerchange', function() {
            if (!refreshing) {
                refreshing = true;
                window.location.reload();
            }
        });
    });
}
</script>
</body>
</html>

