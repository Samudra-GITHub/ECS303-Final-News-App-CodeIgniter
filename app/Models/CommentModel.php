<?php

namespace App\Models;

use CodeIgniter\Model;

class CommentModel extends Model
{
    protected $table         = 'comments';
    protected $returnType    = 'array';
    protected $allowedFields = ['article_id', 'user_id', 'comment', 'status'];

    /** Approved comments of one article, oldest first. */
    public function approvedFor(int $articleId): array
    {
        return $this->db->table('comments c')
            ->select('c.id, c.comment, c.created_at, u.name AS author')
            ->join('users u', 'u.id = c.user_id', 'left')
            ->where(['c.article_id' => $articleId, 'c.status' => 'approved'])
            ->orderBy('c.id', 'ASC')
            ->get()->getResultArray();
    }

    /** Latest comments for the moderation page; pending ones first. */
    public function forModeration(): array
    {
        return $this->db->table('comments c')
            ->select('c.id, c.comment, c.status, c.created_at, u.name AS author, a.title')
            ->join('users u', 'u.id = c.user_id', 'left')
            ->join('articles a', 'a.id = c.article_id')
            ->orderBy("c.status = 'pending'", 'DESC', false)
            ->orderBy('c.id', 'DESC')
            ->get(100)->getResultArray();
    }

    /** Saves a new comment for moderation. Returns an error message or null. */
    public function submit(int $articleId, int $userId, string $text): ?string
    {
        $text = trim($text);
        if (mb_strlen($text) < 2 || mb_strlen($text) > 1000) {
            return 'Comment must be 2 to 1000 characters.';
        }
        $this->insert(['article_id' => $articleId, 'user_id' => $userId, 'comment' => $text, 'status' => 'pending']);

        return null;
    }
}
