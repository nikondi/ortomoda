<section class="welcome-first">
    <div class="container">
        <div class="welcome-first-grid">
            <div class="banner-comfort">
                <img src="/assets/img/pages/welcome/banner-comfort.jpg" alt="" class="banner-comfort__image"/>
                <div class="banner-comfort__content">
                    <div class="banner-comfort__label">принимаем соц. сертификат и ИПРА</div>
                    <div class="banner-comfort__title">
                        Комфорт в&nbsp;движении
                    </div>
                    <div class="banner-comfort__desc">
                        Ортопедическая обувь, адаптивная одежда и&nbsp;индивидуальные решения
                        для&nbsp;взрослых и&nbsp;детей
                    </div>
                    <a href="#" class="banner-comfort__btn btn">
                        <img src="/assets/img/icons/ai.svg" alt="" style="margin-right: 10px;">
                        <span>AI-ассистент</span>
                    </a>
                </div>
            </div>
            <div class="banner-catalog">
                <div class="banner-catalog__title">Каталог</div>
                <a href="#" class="banner-link">Смотреть все</a>
            </div>
            <div class="banner-gos">
                <div class="banner-gos__title">Новый госконтракт</div>
                <div class="banner-gos__desc">Профилактика мозолей благодаря бесшовной конструкции и правильное
                    распределение нагрузки
                </div>
                <a href="#" class="banner-link">Смотреть все</a>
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
    ['id' => 8, 'link' => '#', 'image' => '/assets/img/products/1.jpg', 'label' => null, 'discount' => '-20%', 'is_fav' => false, 'has_cert' => true, 'price' => 7812, 'old_price' => null, 'title' => 'Полуботинки женские 88039-СВ-Т-901'],
];

$categories = [
    ['id' => 1, 'title' => 'Диабетическая стопа', 'description' => 'Профилактика мозолей благодаря бесшовной конструкции и правильное распределение нагрузки', 'link' => '#', 'items' => $sample_products,],
    ['id' => 2, 'title' => 'Отеки и лимфостаз', 'description' => 'Профилактика мозолей благодаря бесшовной конструкции и правильное распределение нагрузки', 'link' => '#', 'items' => $sample_products,],
    ['id' => 3, 'title' => 'Обувь на протез', 'description' => 'Профилактика мозолей благодаря бесшовной конструкции и правильное распределение нагрузки', 'link' => '#', 'items' => $sample_products,],
    ['id' => 4, 'title' => 'Hallux Valgus (косточка)', 'description' => 'Профилактика мозолей благодаря бесшовной конструкции и правильное распределение нагрузки', 'link' => '#', 'items' => $sample_products,],
    ['id' => 5, 'title' => 'Ограниченная мобильность', 'description' => 'Профилактика мозолей благодаря бесшовной конструкции и правильное распределение нагрузки', 'link' => '#', 'items' => $sample_products,],
]
?>
<section class="slider-wrapper cat-sliders-section">
    <div class="container">
        <div class="section-title">Решение под ситуацию</div>

        <div class="cat-sliders">
            <div class="swiper cat-sliders__tabs">
                <div class="swiper-wrapper">
                    <?php foreach ($categories as $i => $cat): ?>
                        <div class="swiper-slide">
                            <div class="cat-trigger<?= $i == 0 ? ' active' : '' ?>" role="button" tabindex="0"
                                 data-cat="<?= $cat['id'] ?>"><?= $cat['title'] ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <?php foreach ($categories as $i => $cat): ?>
                <div class="cat-wrapper"<?= $i > 0 ? ' style="display: none"' : '' ?> data-id="<?= $cat['id'] ?>">
                    <div class="cat-slide">
                        <div class="cat-slide__title"><?= $cat['title'] ?></div>
                        <div class="cat-slide__desc"><?= $cat['description'] ?></div>
                        <a href="<?= $cat['link'] ?>" class="btn cat-slide__btn">Смотреть все</a>
                    </div>
                    <div class="cat-slider swiper" data-id="<?= $cat['id'] ?>">
                        <div class="swiper-wrapper">
                            <?php foreach ($cat['items'] as $product): ?>
                                <div class="swiper-slide">
                                    <?php include VIEW_PATH . 'components/product-card.php'; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="swiper-scrollbar cat-scrollbar slider-scrollbar"></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php
$cats = [
    ['link' => '#', 'image' => '/assets/img/pages/welcome/cat-1.jpg', 'title' => 'ортопедическая обувь'],
    ['link' => '#', 'image' => '/assets/img/pages/welcome/cat-2.jpg', 'title' => 'адаптивная одежда '],
    ['link' => '#', 'image' => '/assets/img/pages/welcome/cat-3.jpg', 'title' => 'Ортопедические стельки'],
    ['link' => '#', 'image' => '/assets/img/pages/welcome/cat-4.jpg', 'title' => 'Технические&nbsp;средства реабилитации'],
]
?>
<section class="welcome-catalog">
    <div class="container">
        <div class="section-title">Каталог</div>
        <div class="welcome-catalog-grid">
            <?php foreach ($cats as $i => $cat): ?>
                <a href="<?= $cat['link'] ?>" class="welcome-catalog-item"
                   style="background-image: url('<?= $cat['image'] ?>');">
                    <div class="welcome-catalog-item__title"><?= $cat['title'] ?></div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php
$advices = [
    ['label' => 'Обувь', 'title' => 'Индивидуальное изготовление обуви', 'link' => '#', 'images' => ['/assets/img/pages/welcome/advice-background-1.jpg', '/assets/img/pages/welcome/advice-background-1-mobile.jpg']],
    ['label' => 'Одежда', 'title' => 'Индивидуальное изготовление одежды', 'link' => '#', 'images' => ['/assets/img/pages/welcome/advice-background-1.jpg', '/assets/img/pages/welcome/advice-background-1.jpg']],
    ['label' => 'Ортопедические стельки', 'title' => 'Индивидуальное изготовление ортопедических стелек', 'link' => '#', 'images' => ['/assets/img/pages/welcome/advice-background-3.jpg', '/assets/img/pages/welcome/advice-background-3.jpg']],
]
?>
<section class="welcome-advices-section">
    <div class="container">
        <div class="welcome-advices-wrapper">
            <div class="swiper welcome-advices-background">
                <div class="swiper-wrapper">
                    <?php foreach ($advices as $i => $advice): ?>
                        <div class="swiper-slide">
                            <picture>
                                <source media="(min-width: 1001px)" srcset="<?= $advice['images'][0] ?>">
                                <img src="<?= $advice['images'][1] ?>" alt="">
                            </picture>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="welcome-advices-content">
                <div class="welcome-advices-triggers"
                     data-labels="<?= htmlspecialchars(json_encode(array_column($advices, 'label'))) ?>">
                    <?php foreach ($advices as $i => $advice): ?>
                        <button type="button"
                                class="welcome-advices-trigger<?= $i == 0 ? ' active' : '' ?>"><?= $advice['label'] ?></button>
                    <?php endforeach; ?>
                </div>
                <div class="swiper welcome-advices">
                    <div class="swiper-wrapper">
                        <?php foreach ($advices as $advice): ?>
                            <div class="swiper-slide">
                                <div class="welcome-advice-title"><?= $advice['title'] ?></div>
                                <a href="<?= $advice['link'] ?>" class="btn">Заказать</a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="welcome-advices-buttons">
                    <button type="button" class="swiper-button-prev">
                        <svg width="28" height="15">
                            <use xlink:href="/assets/img/icons.svg#arrow-left-thin"/>
                        </svg>
                    </button>
                    <button type="button" class="swiper-button-next">
                        <svg width="28" height="15">
                            <use xlink:href="/assets/img/icons.svg#arrow-right-thin"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="welcome-help-section">
    <div class="container">
        <div class="section-title">Нужна помощь с выбором?</div>
        <div class="welcome-help-wrapper">
            <div class="welcome-help" style="background-image: url('/assets/img/pages/welcome/help-1.jpg');">
                <div class="welcome-help-inner">
                    <div class="welcome-help__icon">
                        <img src="/assets/img/icons/laptop.svg" alt="">
                    </div>
                    <div class="welcome-help__label">он-лайн подбор</div>
                    <div class="welcome-help__title">Рассказать о&nbsp;ситуации</div>
                    <div class="welcome-help__text">Ассистент подберет товар, услугу или консультацию</div>
                    <a href="#" class="btn">Написать</a>
                </div>
            </div>
            <div class="welcome-help" style="background-image: url('/assets/img/pages/welcome/help-2.jpg');">
                <div class="welcome-help-inner">
                    <div class="welcome-help__icon welcome-help__icon--green">
                        <img src="/assets/img/icons/person.svg" alt="">
                    </div>
                    <div class="welcome-help__label">индивидуальная консультация</div>
                    <div class="welcome-help__title">Обратиться к&nbsp;ортопеду</div>
                    <div class="welcome-help__text">Для индивидуального изготовления или снятия мерок</div>
                    <a href="#" class="btn">Записаться</a>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="welcome-orto-section">
    <div class="container">
        <div class="welcome-orto-top">
            <div class="section-title">Орто-гид</div>
            <a href="#">
                Перейти в Орто-гид
                <svg width="18" height="10">
                    <use xlink:href="/assets/img/icons.svg#arrow-right"/>
                </svg>
            </a>
        </div>
        <div class="orto-wrapper">
            <a href="#" class="orto-item">
                <img src="/assets/img/icons/orto-guide.svg" alt=""/>
                <div class="orto-item__text">
                    <span>Как определить полноту стопы</span>
                    <svg width="28" height="15">
                        <use xlink:href="/assets/img/icons.svg#arrow-right-thin"/>
                    </svg>
                </div>
            </a>
            <a href="#" class="orto-item">
                <img src="/assets/img/icons/orto-guide.svg" alt=""/>
                <div class="orto-item__text">
                    <span>Как работает электронный сертификат</span>
                    <svg width="28" height="15">
                        <use xlink:href="/assets/img/icons.svg#arrow-right-thin"/>
                    </svg>
                </div>
            </a>
            <a href="#" class="orto-item">
                <img src="/assets/img/icons/orto-guide.svg" alt=""/>
                <div class="orto-item__text">
                    <span>Как выбрать обувь при отеках</span>
                    <svg width="28" height="15">
                        <use xlink:href="/assets/img/icons.svg#arrow-right-thin"/>
                    </svg>
                </div>
            </a>
        </div>
    </div>
</section>

<section class="welcome-about-section">
    <div class="container">
        <div class="welcome-about">
            <div class="welcome-about__text">
                <div class="section-title">25 лет создаем комфорт</div>
                <div class="welcome-about__description">3-D сканирование, цифровое моделирование, автоматизированное и
                    ручное производство
                </div>
                <a href="#" class="btn">Больше о компании</a>
            </div>
            <img src="/assets/img/pages/welcome/about.jpg" alt="" class="welcome-about__image"/>
        </div>
    </div>
</section>