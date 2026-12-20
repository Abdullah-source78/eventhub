<?php // Bottom part of every page. A page can set $pageScript = 'events.js' to load its own JS file. ?>
</main>
<footer class="site-footer">
    <p>&copy; <?= date('Y') ?> EventHub &middot; Course Term Project</p>
</footer>
<script src="js/validation.js"></script>
<?php if (isset($pageScript)): ?>
<script src="js/<?= e($pageScript) ?>"></script>
<?php endif; ?>
</body>
</html>
