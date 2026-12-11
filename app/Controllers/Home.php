<?php

namespace App\Controllers;

use App\Models\ArticleModel;
use App\Models\CategoryModel;

class Home extends BaseController
{
    public function index(): string
    {
        helper(['news']);

        $articleModel  = new ArticleModel();
        $categoryModel = new CategoryModel();

        $shown = [];

        // 1. Top stories: 1 featured + 2 supporting
        $top        = $articleModel->getArticles(['limit' => 3]);
        $featured   = $top[0] ?? null;
        $supporting = array_slice($top, 1, 2);
        foreach ($top as $a) {
            $shown[] = (int) $a['id'];
        }

        // 2. Latest stories
        $latest = $articleModel->getArticles(['exclude' => $shown, 'limit' => 6]);
        foreach ($latest as $a) {
            $shown[] = (int) $a['id'];
        }

        // 3. Category sections
        $categorySections = [];
        foreach (['technology', 'world', 'business', 'sports'] as $slug) {
            $items = $articleModel->getArticles(['category' => $slug, 'exclude' => $shown, 'limit' => 4]);
            if (!empty($items)) {
                $lead = array_shift($items);
                $categorySections[$slug] = [
                    'name'  => $categoryModel->getCategoryName($slug),
                    'lead'  => $lead,
                    'items' => $items,
                ];
            }
        }

        // 4. Breaking & Trending
        $breaking = $articleModel->getBreaking(6);
        $trending = $articleModel->getTrending(5);

        return view('home/index', [
            'pageTitle'        => SITE_NAME . ' — ' . SITE_TAGLINE,
            'activeCategory'   => 'home',
            'featured'         => $featured,
            'supporting'       => $supporting,
            'latest'           => $latest,
            'categorySections' => $categorySections,
            'breaking'         => $breaking,
            'trending'         => $trending,
            'categories'       => $categoryModel->getCachedCategories(),
        ]);
    }
}
