<?php
/**
 * @var array{id: int, link: string, image: string, label: string|null, discount: string|null, is_fav: bool, has_cert: bool, price: int, old_price: int|null, title: string} $product
 */
?>
<div class="product-card">
    <div class="product-card-top">
        <button class="product-card__fav<?= $product['is_fav'] ? ' is-fav' : '' ?>" data-id="<?= $product['id'] ?>">
            <svg width="22" height="19">
                <use xlink:href="/assets/img/icons.svg#fav"/>
            </svg>
        </button>
        <div class="product-card__badges">
            <?php if (!empty($product['discount'])): ?>
                <div class="product-card-badge product-card-badge--discount"><?= $product['discount'] ?></div>
            <?php endif; ?>
            <?php if (!empty($product['label'])): ?>
                <div class="product-card-badge product-card-badge--label"><?= $product['label'] ?></div>
            <?php endif; ?>
        </div>

        <a href="<?= $product['link'] ?>" class="product-card__image">
            <img src="<?= $product['image'] ?>" alt=""/>
        </a>

        <?php if ($product['has_cert']): ?>
            <div class="product-card-label">сертификат СФР</div>
        <?php endif; ?>
    </div>
    <div class="product-card-bottom">
        <div class="product-card__prices">
            <div class="product-card__price"><?= price_format($product['price']) ?> руб</div>
            <?php if (!empty($product['old_price'])): ?>
                <div class="product-card__old-price"><?= price_format($product['old_price']) ?> руб</div>
            <?php endif; ?>
        </div>
        <a href="<?= $product['link'] ?>" class="product-card__title"><?= $product['title'] ?></a>
    </div>
</div>

