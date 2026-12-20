<?php
/**
 * @var array $breadcrumbs
 */
?>
<section class="breadcrumbs-section">
    <div class="container">
        <ul class="breadcrumbs">
            <?php foreach ($breadcrumbs as $breadcrumb): ?>
                <?php if (is_array($breadcrumb)): ?>
                    <a href="<?= $breadcrumb[0] ?>"><?= $breadcrumb[1] ?></a>
                <?php else: ?>
                    <span><?= $breadcrumb ?></span>
                <?php endif; ?>
            <?php endforeach; ?>
        </ul>
    </div>
</section>
