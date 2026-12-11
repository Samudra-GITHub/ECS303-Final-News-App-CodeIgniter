<?php

namespace App\Controllers;

use App\Models\ArticleModel;

class Articles extends BaseController
{
    public function view(string|int|null $slugOrId = null)
    {
        helper(['news']);

        $key = $slugOrId ?? $this->request->getGet('slug') ?? $this->request->getGet('id');
        if (!$key) {
            return $this->notFound();
        }

        $articleModel = new ArticleModel();
        $article      = $articleModel->getArticleBySlugOrId($key);

        if (!$article) {
            return $this->notFound();
        }

        // Increment view count
        $articleModel->incrementViews((int) $article['id']);

        $related  = $articleModel->getArticles([
            'category' => $article['category'],
            'exclude'  => [$article['id']],
            'limit'    => 3,
        ]);
        $trending = $articleModel->getTrending(5);

        return view('articles/view', [
            'pageTitle'      => $article['title'] . ' — ' . SITE_NAME,
            'activeCategory' => $article['category'] ?? '',
            'article'        => $article,
            'related'        => $related,
            'trending'       => $trending,
            'comments'       => (new \App\Models\CommentModel())->approvedFor((int) $article['id']),
        ]);
    }

    private function notFound()
    {
        $this->response->setStatusCode(404);
        return view('articles/not_found', [
            'pageTitle'      => 'Article not found — ' . SITE_NAME,
            'activeCategory' => '',
        ]);
    }
}

