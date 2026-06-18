    </main>
    <footer class="site-footer">
        <div class="footer-content">
            <p>&copy; <?= date('Y') ?> EventEase — ICS 2203 Final Project</p>
            <p class="footer-tagline">Discover. Register. Participate.</p>
        </div>
    </footer>
    <script src="<?= asset('assets/js/main.js') ?>"></script>
    <?php if (isset($extraScripts)): ?>
        <?php foreach ($extraScripts as $script): ?>
            <script src="<?= asset($script) ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>
