<?php
$breadcrumbs = [
    ['/', 'Главная'],
    ['/catalog', 'Каталог'],
    'Женская ортопедическая обувь'
];

include VIEW_PATH . "/partials/breadcrumbs.php";
?>
<section class="catalog-heading-section">
    <div class="container catalog-heading">
        <h1>Женская ортопедическая обувь</h1>
        <div class="catalog-heading__count">(128 моделей)</div>
    </div>
</section>

<section class="category-desc-section">
    <div class="container category-desc">
        Женские ортопедические ботинки для повседневной носки, работы, восстановления после травм и различных
        особенностей стопы.
    </div>
</section>


<?php
$cat_links = [
    ['#', 'При пяточной шпоре'],
    ['#', 'При плоскостопии'],
    ['#', 'На протез'],
    ['#', 'Для офиса'],
    ['#', 'Легкие'],
    ['#', 'Комфортная обувь'],
    ['#', 'При пяточной шпоре'],
    ['#', 'При плоскостопии'],
    ['#', 'На протез'],
    ['#', 'Для офиса'],
    ['#', 'Легкие'],
    ['#', 'Комфортная обувь'],
]
?>
<section class="category-links-section slider-wrapper">
    <div class="container">
        <div class="swiper cats-inslider">
            <div class="swiper-wrapper">
                <?php foreach ($cat_links as $link): ?>
                    <div class="swiper-slide">
                        <a href="<?= $link[0] ?>" class="cat-link"><?= $link[1] ?></a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<?php
$sample_products = [
    ['id' => 1, 'link' => '#', 'image' => '/assets/img/products/1.jpg', 'label' => 'ХИТ', 'discount' => null, 'is_fav' => false, 'has_cert' => false, 'price' => 7812, 'old_price' => 10812, 'title' => 'Полуботинки женские 88039-СВ-Т-901'],
    ['id' => 2, 'link' => '#', 'image' => '/assets/img/products/2.jpg', 'label' => null, 'discount' => '-20%', 'is_fav' => true, 'has_cert' => true, 'price' => 7812, 'old_price' => null, 'title' => 'Полуботинки женские 88039-СВ-Т-901'],
    ['id' => 3, 'link' => '#', 'image' => '/assets/img/products/3.png', 'label' => 'ХИТ', 'discount' => null, 'is_fav' => false, 'has_cert' => true, 'price' => 7812, 'old_price' => null, 'title' => 'Полуботинки женские 88039-СВ-Т-901'],
    ['id' => 4, 'link' => '#', 'image' => '/assets/img/products/2.jpg', 'label' => null, 'discount' => '-20%', 'is_fav' => false, 'has_cert' => true, 'price' => 7812, 'old_price' => null, 'title' => 'Полуботинки женские 88039-СВ-Т-901'],
    ['id' => 5, 'link' => '#', 'image' => '/assets/img/products/1.jpg', 'label' => 'ХИТ', 'discount' => null, 'is_fav' => false, 'has_cert' => false, 'price' => 7812, 'old_price' => 10812, 'title' => 'Полуботинки женские 88039-СВ-Т-901'],
    ['id' => 6, 'link' => '#', 'image' => '/assets/img/products/3.png', 'label' => null, 'discount' => '-20%', 'is_fav' => false, 'has_cert' => true, 'price' => 7812, 'old_price' => null, 'title' => 'Полуботинки женские 88039-СВ-Т-901'],
    ['id' => 7, 'link' => '#', 'image' => '/assets/img/products/1.jpg', 'label' => 'ХИТ', 'discount' => null, 'is_fav' => false, 'has_cert' => true, 'price' => 7812, 'old_price' => null, 'title' => 'Полуботинки женские 88039-СВ-Т-901'],
    ['id' => 8, 'link' => '#', 'image' => '/assets/img/products/2.jpg', 'label' => null, 'discount' => '-20%', 'is_fav' => false, 'has_cert' => true, 'price' => 7812, 'old_price' => null, 'title' => 'Полуботинки женские 88039-СВ-Т-901'],
    ['id' => 9, 'link' => '#', 'image' => '/assets/img/products/3.png', 'label' => null, 'discount' => '-20%', 'is_fav' => false, 'has_cert' => true, 'price' => 7812, 'old_price' => null, 'title' => 'Полуботинки женские 88039-СВ-Т-901'],
];

?>
<section class="cat-section">
    <div class="container">
        <div class="cat-inwrapper">
            <div class="cat-filters">

            </div>
            <div class="cat-products">
                <div class="cat-current-filters">
                    <div class="cat-cf-tags">
                        <span>Фильтры:</span>
                        <div class="cat-cf-tags__list">
                            <div class="cat-cf-tag">
                                <span>В наличии</span>
                                <button type="button">
                                    <svg height="8" width="8">
                                        <use xlink:href="/assets/img/icons.svg#times"></use>
                                    </svg>
                                </button>
                            </div>
                            <div class="cat-cf-tag">
                                <span>Для женщин</span>
                                <button type="button">
                                    <svg height="8" width="8">
                                        <use xlink:href="/assets/img/icons.svg#times"></use>
                                    </svg>
                                </button>
                            </div>
                            <div class="cat-cf-tag reset-all">
                                <span>Сбросить все</span>
                                <button type="button">
                                    <svg height="8" width="8">
                                        <use xlink:href="/assets/img/icons.svg#times"></use>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="custom-select">
                        <select name="sort">
                            <option value="popular">По популярности</option>
                            <option value="price-asc">Дешевле</option>
                            <option value="price-desc">Дороже</option>
                        </select>
                    </div>
                </div>
                <div class="products-grid">
                    <?php foreach ($sample_products as $product): ?>
                        <?php include VIEW_PATH . 'components/product-card.php'; ?>
                    <?php endforeach; ?>
                </div>
                <button type="button" class="btn cat-more">
                    Показать ещё
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M11.5 4.5L11.5 18.5M5.5 12.375L11.5 18.5L17.5 12.375" stroke-width="2"
                              stroke-linecap="round" stroke-linejoin="round" stroke="#F9F9F9"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</section>

<section class="cat-ai-section">
    <div class="container">
        <div class="cat-ai-advice">
            <div class="cat-ai-advice__text">
                <div class="cat-ai-advice__title">Не знаете с чего начать?</div>
                <p>Опишите ситуацию, а ИИ-помощник предложит готовую модель, индивидуальное решение или консультацию</p>
            </div>
            <a href="#" class="btn">
                <img src="/assets/img/icons/ai.svg" alt="" style="margin-right: 10px">
                Начать подбор
            </a>
        </div>
    </div>
</section>