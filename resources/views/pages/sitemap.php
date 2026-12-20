<?php
/**
 * @var string $title
 * @var string $content
 */
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title></title>

    <!-- TODO dev -->
    <meta name="robots" content="noindex, nofollow">

    <style>
        li {
            padding: 5px;
        }

        ul {
            padding-left: 20px;
        }
    </style>
</head>
<body class="no-js">
<ul>
    <li><a href="/">Главная</a></li>
    <li>
        <a>Каталог</a>
        <ul>
            <li><a href="/catalog/products.html">Товары</a></li>
        </ul>
    </li>
</ul>

<?php if (!defined('BUILD')): ?>
    <?= vite(['resources/js/app.ts']) ?>
    <!-- vite scripts for develop -->
<?php endif; ?>
</body>
</html>