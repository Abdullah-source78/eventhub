<?php
// Bottom of every page. Pages can set $scripts = ['events.js', ...] to load JS files.
$base = base_url();
?>
</main>
<footer class="site-footer">
    <p>&copy; <?= date('Y') ?> EventHub &middot; Course Term Project</p>
</footer>
<script src="<?= $base ?>js/validation.js"></script>
<?php foreach ($scripts ?? [] as $script): ?>
<script src="<?= $base ?>js/<?= e($script) ?>"></script>
<?php endforeach; ?>
</body>
</html>
