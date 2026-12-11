<?php

namespace App\Controllers;

use App\Models\ArticleModel;
use App\Models\CommentModel;

/** Comment form on the article page. */
class Comments extends BaseController
{
    public function store(string $slug)
    {
        $userId  = (int) session()->get('user_id');
        $article = (new ArticleModel())->getArticleBySlugOrId($slug);

        if (!$userId) {
            return redirect()->to(base_url('login'));
        }
        if (!$article) {
            return redirect()->to(base_url('/'));
        }

        $error = (new CommentModel())->submit((int) $article['id'], $userId, (string) $this->request->getPost('comment'));

        return redirect()->to(base_url('article/' . $article['slug']) . '#comments')
            ->with('comment_message', $error ?? 'Thank you. Your comment will appear after an editor approves it.');
    }
}
