<?php

namespace App\Controllers;

class CatalogController extends Controller
{
    public function products(): string
    {
        return $this->render("pages/catalog/products", [
            'title' => 'Женская ортопедическая обувь',
        ]);
    }
}