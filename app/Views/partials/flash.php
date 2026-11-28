<?php if (isset($_SESSION['flash'])): ?>
<div class="container">
    <div class="notice <?= $_SESSION[ 'flash' ]['type'] === 'error' ? 'danger' : '' ?>" role="status"><?= e($_SESSION['flash']['message']) ?></div>
</div>
<?php endif; ?>
