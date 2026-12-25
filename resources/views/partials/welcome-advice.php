

        <?php
        $advices = [
            ['label' => 'Обувь', 'title' => 'Индивидуальное изготовление обуви', 'link' => '#', 'images' => ['/assets/img/pages/welcome/advice-background-1.jpg', '/assets/img/pages/welcome/advice-background-1-mobile.jpg']],
            ['label' => 'Одежда', 'title' => 'Индивидуальное изготовление одежды', 'link' => '#', 'images' => ['/assets/img/pages/welcome/advice-background-1.jpg', '/assets/img/pages/welcome/advice-background-1.jpg']],
            ['label' => 'Ортопедические стельки', 'title' => 'Индивидуальное изготовление ортопедических стелек', 'link' => '#', 'images' => ['/assets/img/pages/welcome/advice-background-3.jpg', '/assets/img/pages/welcome/advice-background-3.jpg']],
        ]
        ?>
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
