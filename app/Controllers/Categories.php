<?php

namespace App\Controllers;

use App\Models\ArticleModel;
use App\Models\CategoryModel;

class Categories extends BaseController
{
    private const PER_PAGE = 9;

    public function view(?string $categorySlug = null)
    {
        helper(['news']);

        $slug = $categorySlug ?? $this->request->getGet('slug') ?? '';
        $categories = all_categories();

        if ($slug === '' || !array_key_exists($slug, $categories)) {
            $this->response->setStatusCode(404);
            return view('categories/not_found', [
                'pageTitle'      => 'Section not found — ' . SITE_NAME,
                'activeCategory' => '',
            ]);
        }

        $articleModel = new ArticleModel();
        $total        = $articleModel->countArticles($slug);
        $pages        = max(1, (int) ceil($total / self::PER_PAGE));
        $page         = min($pages, max(1, (int) ($this->request->getGet('page') ?? 1)));

        $articles = $articleModel->getArticles([
            'category' => $slug,
            'limit'    => self::PER_PAGE,
            'offset'   => ($page - 1) * self::PER_PAGE,
        ]);

        $name = $categories[$slug];

        return view('categories/view', [
            'pageTitle'      => $name . ' — ' . SITE_NAME,
            'activeCategory' => $slug,
            'name'           => $name,
            'slug'           => $slug,
            'articles'       => $articles,
            'total'          => $total,
            'page'           => $page,
            'pages'          => $pages,
            'baseUrl'        => category_url($slug) . '?',
        ]);
    }
}

