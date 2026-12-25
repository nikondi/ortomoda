<?php

use App\Controllers\CatalogController;
use App\Controllers\SitemapController;
use App\Controllers\WelcomeController;
use Engine\Router;

Router::get('/sitemap', SitemapController::class);

Router::get('/', WelcomeController::class);

Router::get('/catalog', [CatalogController::class, 'categories']);
Router::get('/catalog/products', [CatalogController::class, 'products']);
