<?php

namespace App\Controllers;

use App\Models\ArticleModel;

class Search extends BaseController
{
    private const PER_PAGE = 9;

    public function index(): string
    {
        helper(['news']);

        $q     = trim((string) $this->request->getGet('q'));
        $q     = mb_substr($q, 0, 100);
        $error = '';

        $articles = [];
        $total    = 0;

        if ($q === '') {
            $error = 'Type a word or phrase to search the news.';
        } elseif (mb_strlen($q) < 2) {
            $error = 'Please enter at least 2 characters.';
        } else {
            $articleModel = new ArticleModel();
            $total        = $articleModel->countSearch($q);
        }

        $pages = max(1, (int) ceil($total / self::PER_PAGE));
        $page  = min($pages, max(1, (int) ($this->request->getGet('page') ?? 1)));

        if ($total > 0 && isset($articleModel)) {
            $articles = $articleModel->searchArticles($q, self::PER_PAGE, ($page - 1) * self::PER_PAGE);
        }

        return view('search/index', [
            'pageTitle'  => ($q !== '' ? 'Search: ' . $q : 'Search') . ' — ' . SITE_NAME,
            'searchTerm' => $q,
            'q'          => $q,
            'error'      => $error,
            'articles'   => $articles,
            'total'      => $total,
            'page'       => $page,
            'pages'      => $pages,
            'baseUrl'    => base_url('search?q=' . urlencode($q) . '&'),
        ]);
    }
}

