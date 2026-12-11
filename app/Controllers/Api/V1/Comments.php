<?php

namespace App\Controllers\Api\V1;

use App\Models\ArticleModel;
use App\Models\CommentModel;

class Comments extends BaseApi
{
    public function index(string $slug)
    {
        $article = (new ArticleModel())->getArticleBySlugOrId($slug);
        if (!$article) {
            return $this->failNotFound('Article not found.');
        }

        return $this->respond(['data' => (new CommentModel())->approvedFor((int) $article['id'])]);
    }

    public function create(string $slug)
    {
        $article = (new ArticleModel())->getArticleBySlugOrId($slug);
        if (!$article) {
            return $this->failNotFound('Article not found.');
        }

        $text  = (string) ($this->input()['comment'] ?? '');
        $error = (new CommentModel())->submit((int) $article['id'], (int) $this->user()['id'], $text);

        return $error
            ? $this->failValidationErrors($error)
            : $this->respondCreated(['message' => 'Comment sent for approval.']);
    }
}
