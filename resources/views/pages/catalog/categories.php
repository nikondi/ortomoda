<?php
$sections = [
    [
        'title' => 'Ортопедическая обувь',
        'items' => [
            ['link' => '/catalog/products', 'image' => '/assets/img/categories/1.jpg', 'title' => 'женская обувь'],
            ['link' => '/catalog/products', 'image' => '/assets/img/categories/1.jpg', 'title' => 'мужская обувь'],
            ['link' => '/catalog/products', 'image' => '/assets/img/categories/1.jpg', 'title' => 'детская обувь'],
        ]
    ],
    [
        'title' => 'Одежда',
        'items' => [
            ['link' => '/catalog/products', 'image' => '/assets/img/categories/1.jpg', 'title' => 'женская одежда'],
            ['link' => '/catalog/products', 'image' => '/assets/img/categories/1.jpg', 'title' => 'мужская одежда'],
            ['link' => '/catalog/products', 'image' => '/assets/img/categories/1.jpg', 'title' => 'детская одежда'],
        ]
    ],
    [
        'title' => 'Аксессуары и ТСР',
        'items' => [
            ['link' => '/catalog/products', 'image' => '/assets/img/categories/2.jpg', 'title' => 'Ортопедические стельки'],
            ['link' => '/catalog/products', 'image' => '/assets/img/categories/2.jpg', 'title' => 'Уход за обувью'],
            ['link' => '/catalog/products', 'image' => '/assets/img/categories/2.jpg', 'title' => 'Аксессуары'],
            ['link' => '/catalog/products', 'image' => '/assets/img/categories/2.jpg', 'title' => 'Технические средства реабилитации'],
        ]
    ],
]
?>
<?php
$breadcrumbs = [
    ['/', 'Главная'],
    'Каталог'
];

include VIEW_PATH . "/partials/breadcrumbs.php";
?>
<section class="catalog-heading-section">
    <div class="container catalog-heading">
        <h1>Каталог</h1>
    </div>
</section>

<section class="catalog-categories-section">
    <div class="container">
        <div class="catalog-categories">
            <?php foreach ($sections as $section): ?>
                <div class="catalog-category">
                    <div class="catalog-category-title"><?= $section['title'] ?></div>
                    <div class="catalog-category-grid">
                        <?php foreach ($section['items'] as $item): ?>
                            <a href="<?= $item['link'] ?>" style="background-image: url('<?= $item['image'] ?>');" class="cs-category">
                                <div><?= $item['title'] ?></div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>


<?php include VIEW_PATH . 'partials/cat-ai-section.php'; ?>
<section class="cat-advices-section">
    <div class="container">
        <?php include VIEW_PATH . 'partials/welcome-advice.php'; ?>
    </div>
</section>

