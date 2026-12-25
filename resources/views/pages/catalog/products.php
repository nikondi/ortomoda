<?php
$filters = [
    [
        'title' => 'Наличие',
        'slide' => true,
        'opened' => true,
        'items' => [
            ['type' => 'checkbox', 'name' => 'in_stock', 'label' => 'В наличии'],
            ['type' => 'checkbox', 'name' => 'out_stock', 'label' => 'Под заказ'],
        ]
    ],
    [
        'title' => 'Пол',
        'slide' => true,
        'opened' => true,
        'items' => [
            ['type' => 'checkbox', 'name' => 'woman', 'label' => 'Женский'],
        ]
    ],
    [
        'title' => 'Назначение',
        'slide' => true,
        'opened' => true,
        'items' => [
            ['type' => 'checkbox', 'name' => 'woman', 'label' => 'Диабетическая стопа'],
            ['type' => 'checkbox', 'name' => 'woman', 'label' => 'Лимфостаз'],
            ['type' => 'checkbox', 'name' => 'woman', 'label' => 'Под протез'],
            ['type' => 'checkbox', 'name' => 'woman', 'label' => 'Пяточная шпора'],
            ['type' => 'checkbox', 'name' => 'woman', 'label' => 'Пяточная шпора', 'hidden' => true],
            ['type' => 'checkbox', 'name' => 'woman', 'label' => 'Пяточная шпора', 'hidden' => true],
            ['type' => 'checkbox', 'name' => 'woman', 'label' => 'Пяточная шпора', 'hidden' => true],
            ['type' => 'checkbox', 'name' => 'woman', 'label' => 'Пяточная шпора', 'hidden' => true],
            ['type' => 'checkbox', 'name' => 'woman', 'label' => 'Пяточная шпора', 'hidden' => true],
        ]
    ],
    [
        'title' => 'Размер',
        'slide' => true,
        'opened' => true,
        'items' => [
            ['type' => 'checkbox', 'name' => 'woman', 'label' => '37'],
            ['type' => 'checkbox', 'name' => 'woman', 'label' => '38'],
            ['type' => 'checkbox', 'name' => 'woman', 'label' => '39'],
            ['type' => 'checkbox', 'name' => 'woman', 'label' => '40'],
            ['type' => 'checkbox', 'name' => 'woman', 'label' => 'Пяточная шпора', 'hidden' => true],
            ['type' => 'checkbox', 'name' => 'woman', 'label' => 'Пяточная шпора', 'hidden' => true],
            ['type' => 'checkbox', 'name' => 'woman', 'label' => 'Пяточная шпора', 'hidden' => true],
            ['type' => 'checkbox', 'name' => 'woman', 'label' => 'Пяточная шпора', 'hidden' => true],
            ['type' => 'checkbox', 'name' => 'woman', 'label' => 'Пяточная шпора', 'hidden' => true],
        ]
    ],
    [
        'title' => 'Сезон',
        'slide' => true,
        'opened' => true,
        'items' => [
            ['type' => 'checkbox', 'name' => 'woman', 'label' => 'Демисезон'],
            ['type' => 'checkbox', 'name' => 'woman', 'label' => 'Лето'],
            ['type' => 'checkbox', 'name' => 'woman', 'label' => 'Зима'],
            ['type' => 'checkbox', 'name' => 'woman', 'label' => 'Всесезон'],
        ]
    ],
    [
        'title' => 'Материал верха',
        'slide' => true,
        'items' => [
            ['type' => 'checkbox', 'name' => 'woman', 'label' => 'Демисезон'],
            ['type' => 'checkbox', 'name' => 'woman', 'label' => 'Демисезон'],
            ['type' => 'checkbox', 'name' => 'woman', 'label' => 'Демисезон'],
            ['type' => 'checkbox', 'name' => 'woman', 'label' => 'Демисезон'],
            ['type' => 'checkbox', 'name' => 'woman', 'label' => 'Пяточная шпора', 'hidden' => true],
            ['type' => 'checkbox', 'name' => 'woman', 'label' => 'Пяточная шпора', 'hidden' => true],
            ['type' => 'checkbox', 'name' => 'woman', 'label' => 'Пяточная шпора', 'hidden' => true],
            ['type' => 'checkbox', 'name' => 'woman', 'label' => 'Пяточная шпора', 'hidden' => true],
            ['type' => 'checkbox', 'name' => 'woman', 'label' => 'Пяточная шпора', 'hidden' => true],
        ]
    ],
    [
        'title' => 'Цвет',
        'slide' => true,
        'items' => [
            ['type' => 'checkbox', 'name' => 'woman', 'label' => 'Демисезон'],
        ]
    ],
    [
        'title' => 'Полнота',
        'slide' => true,
        'items' => [
            ['type' => 'checkbox', 'name' => 'woman', 'label' => 'Демисезон'],
        ]
    ],
    [
        'title' => 'Тип застежки',
        'slide' => true,
        'items' => [
            ['type' => 'checkbox', 'name' => 'woman', 'label' => 'Демисезон'],
        ]
    ],
    [
        'title' => 'Стелька',
        'slide' => true,
        'items' => [
            ['type' => 'checkbox', 'name' => 'woman', 'label' => 'Демисезон'],
        ]
    ],
    [
        'title' => 'Код СФР',
        'slide' => true,
        'items' => [
            ['type' => 'checkbox', 'name' => 'woman', 'label' => 'Демисезон'],
        ]
    ],
    [
        'title' => 'Цена руб',
        'slide' => false,
        'items' => [
            ['type' => 'range', 'name' => ['price_from', 'price_to'], 'label' => 'Демисезон'],
        ]
    ],
]
?>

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
        <div class="container">
            <div class="category-desc">
                Женские ортопедические ботинки для повседневной носки, работы, восстановления после травм и различных
                особенностей стопы.
            </div>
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
                <form class="cat-filters-wrapper">
                    <div class="cf-heading">
                        Фильтры
                        <button type="button" class="cf-close">
                            <img src="/assets/img/icons/times.svg" alt=""/>
                        </button>
                    </div>
                    <div class="cat-filters">
                        <div class="cf-tags cf-tags--mobile">
                            <span>Ваш выбор:</span>
                            <div class="cf-tags__list">
                                <div class="cf-tag">
                                    <span>В наличии</span>
                                    <button type="button">
                                        <svg height="8" width="8">
                                            <use xlink:href="/assets/img/icons.svg#times"></use>
                                        </svg>
                                    </button>
                                </div>
                                <div class="cf-tag">
                                    <span>Для женщин</span>
                                    <button type="button">
                                        <svg height="8" width="8">
                                            <use xlink:href="/assets/img/icons.svg#times"></use>
                                        </svg>
                                    </button>
                                </div>
                                <div class="cf-tag reset-all">
                                    <span>Сбросить все</span>
                                    <button type="button">
                                        <svg height="8" width="8">
                                            <use xlink:href="/assets/img/icons.svg#times"></use>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <?php foreach ($filters as $filter): ?>
                            <?php $hasHidden = in_array(true, array_column($filter['items'], 'hidden')); ?>
                            <div
                                class="cf-group<?= $filter['slide'] ? ' slide' : '' ?><?= $hasHidden ? ' has-hidden' : '' ?>">
                                <div
                                    class="cf-group__title<?= ($filter['opened'] ?? false) ? ' active' : '' ?>"><?= $filter['title'] ?></div>
                                <div class="cf-group__content<?= ($filter['opened'] ?? false) ? ' active' : '' ?>">
                                    <?php foreach ($filter['items'] as $item): ?>
                                        <?php if ($item['type'] == 'checkbox'): ?>
                                            <label
                                                class="cf-checkbox<?= ($item['hidden'] ?? false) ? ' hidden' : '' ?>">
                                                <input type="checkbox" name="<?= $item['name']; ?>"/>
                                                <span></span>
                                                <span><?= $item['label'] ?></span>
                                            </label>
                                        <?php elseif ($item['type'] == 'range'): ?>
                                            <div class="cf-range" data-min="5000" data-max="30000" data-step="1">
                                                <div class="cf-range__fields">
                                                    <input class="cf-range__field cf-range__field--from" type="text"
                                                           name="<?= $item['name'][0] ?>" inputmode="numeric"
                                                           aria-label="От">
                                                    <input class="cf-range__field cf-range__field--to" type="text"
                                                           name="<?= $item['name'][1] ?>" inputmode="numeric"
                                                           aria-label="До">
                                                </div>
                                                <div class="cf-range__slider">
                                                    <div class="cf-range__track"></div>
                                                    <input class="cf-range__thumb cf-range__thumb--from" type="range"
                                                           aria-label="От">
                                                    <input class="cf-range__thumb cf-range__thumb--to" type="range"
                                                           aria-label="До">
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                    <?php if ($hasHidden): ?>
                                        <button type="button" class="cf-show-hidden">
                                            Показать все
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="cf-footer">
                        <button type="submit" class="btn">
                        <span>
                            Показать <span>60</span> товаров
                        </span>
                        </button>
                    </div>
                </form>
                <div class="cat-products">
                    <div class="cat-current-filters">
                        <button type="button" class="cf-open">
                            <img src="/assets/img/icons/filters.svg" alt="">
                            <span>Фильтры <span>(3)</span></span>
                        </button>
                        <div class="cf-tags cf-tags--desktop">
                            <span>Фильтры:</span>
                            <div class="cf-tags__list">
                                <div class="cf-tag">
                                    <span>В наличии</span>
                                    <button type="button">
                                        <svg height="8" width="8">
                                            <use xlink:href="/assets/img/icons.svg#times"></use>
                                        </svg>
                                    </button>
                                </div>
                                <div class="cf-tag">
                                    <span>Для женщин</span>
                                    <button type="button">
                                        <svg height="8" width="8">
                                            <use xlink:href="/assets/img/icons.svg#times"></use>
                                        </svg>
                                    </button>
                                </div>
                                <div class="cf-tag reset-all">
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

<?php include VIEW_PATH . 'partials/cat-ai-section.php'; ?>