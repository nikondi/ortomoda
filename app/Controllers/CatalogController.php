<?php

namespace App\Controllers;

class CatalogController extends Controller
{
    public function categories(): string
    {
        return $this->render("pages/catalog/categories", [
            'title' => 'Каталог',
        ]);
    }

    public function products(): string
    {
        return $this->render("pages/catalog/products", [
            'title' => 'Женская ортопедическая обувь',
        ]);
    }
}