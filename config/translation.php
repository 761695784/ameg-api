<?php

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductCharacteristic;
use App\Models\Realisation;
use App\Models\Service;
use App\Models\Subcategory;

return [
    'source_locale' => 'fr',
    'locales' => ['fr', 'en'],

    // Modèles dont les champs $translatable sont traduits
    'models' => [
        Product::class,
        ProductCharacteristic::class,
        Category::class,
        Subcategory::class,
        Service::class,
        Realisation::class,
    ],

    'deepl' => [
        'key' => env('DEEPL_API_KEY'),
        'url' => env('DEEPL_API_URL', 'https://api-free.deepl.com/v2/translate'),
        'glossary_id' => env('DEEPL_GLOSSARY_ID'), // optionnel, voir plus bas
        'target_lang' => ['en' => 'EN-GB'],
    ],
];
