<?php

namespace App\Models;

use CodeIgniter\Model;

class ArticleModel extends Model
{
    protected $table            = 'articles';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'category_id',
        'author_id',
        'title',
        'slug',
        'summary',
        'body',
        'image',
        'status',
        'published_at',
        'is_breaking',
        'views',
    ];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';

    /**
     * Get published articles, ordered newest first.
     * Options:
     *   category (slug), exclude (array of IDs), limit (int), offset (int)
     */
    public function getArticles(array $options = []): array
    {
        $builder = $this->db->table('articles a')
            ->select("a.id, a.slug, a.title, a.summary AS excerpt, a.image, a.published_at, a.is_breaking, a.views, c.slug AS category, COALESCE(u.name, 'Staff Reporter') AS author")
            ->join('categories c', 'c.id = a.category_id', 'left')
            ->join('users u', 'u.id = a.author_id', 'left')
            ->where('a.status', 'published');

        if (!empty($options['category'])) {
            $builder->where('c.slug', $options['category']);
        }

        if (!empty($options['exclude']) && is_array($options['exclude'])) {
            $builder->whereNotIn('a.id', array_map('intval', $options['exclude']));
        }

        $builder->orderBy('a.published_at', 'DESC');

        $limit  = (int) ($options['limit'] ?? 10);
        $offset = (int) ($options['offset'] ?? 0);

        return $builder->get($limit, $offset)->getResultArray();
    }

    /**
     * Get one published article with full body, or null if not found.
     * Accepts slug (string) or ID (int/numeric string).
     */
    public function getArticleBySlugOrId(int|string $key): ?array
    {
        $builder = $this->db->table('articles a')
            ->select("a.id, a.category_id, a.slug, a.title, a.summary AS excerpt, a.summary, a.body, a.image, a.published_at, a.is_breaking, a.views, a.status, c.slug AS category, c.name AS category_name, COALESCE(u.name, 'Staff Reporter') AS author")
            ->join('categories c', 'c.id = a.category_id', 'left')
            ->join('users u', 'u.id = a.author_id', 'left')
            ->where('a.status', 'published');

        if (is_numeric($key)) {
            $builder->where('a.id', (int) $key);
        } else {
            $builder->where('a.slug', (string) $key);
        }

        $row = $builder->get()->getRowArray();
        return $row ?: null;
    }

    /**
     * Breaking headlines for the ticker.
     */
    public function getBreaking(int $limit = 6): array
    {
        return $this->db->table('articles a')
            ->select("a.id, a.slug, a.title, a.summary AS excerpt, a.image, a.published_at, a.is_breaking, a.views, c.slug AS category, COALESCE(u.name, 'Staff Reporter') AS author")
            ->join('categories c', 'c.id = a.category_id', 'left')
            ->join('users u', 'u.id = a.author_id', 'left')
            ->where('a.status', 'published')
            ->where('a.is_breaking', 1)
            ->orderBy('a.published_at', 'DESC')
            ->get($limit)
            ->getResultArray();
    }

    /**
     * Most-viewed articles for trending sidebar.
     */
    public function getTrending(int $limit = 5): array
    {
        return $this->db->table('articles a')
            ->select("a.id, a.slug, a.title, a.summary AS excerpt, a.image, a.published_at, a.is_breaking, a.views, c.slug AS category, COALESCE(u.name, 'Staff Reporter') AS author")
            ->join('categories c', 'c.id = a.category_id', 'left')
            ->join('users u', 'u.id = a.author_id', 'left')
            ->where('a.status', 'published')
            ->orderBy('a.views', 'DESC')
            ->get($limit)
            ->getResultArray();
    }

    /**
     * Atomically increment view count.
     */
    public function incrementViews(int $id): void
    {
        $this->db->table('articles')
            ->set('views', 'views + 1', false)
            ->where('id', $id)
            ->update();
    }

    /**
     * Count published articles (optionally in a category).
     */
    public function countArticles(string $categorySlug = ''): int
    {
        $builder = $this->db->table('articles a')
            ->join('categories c', 'c.id = a.category_id', 'left')
            ->where('a.status', 'published');

        if ($categorySlug !== '') {
            $builder->where('c.slug', $categorySlug);
        }

        return $builder->countAllResults();
    }

    /**
     * Search title, summary and body of published articles.
     */
    public function searchArticles(string $term, int $limit, int $offset = 0): array
    {
        return $this->db->table('articles a')
            ->select("a.id, a.slug, a.title, a.summary AS excerpt, a.image, a.published_at, a.is_breaking, a.views, c.slug AS category, COALESCE(u.name, 'Staff Reporter') AS author")
            ->join('categories c', 'c.id = a.category_id', 'left')
            ->join('users u', 'u.id = a.author_id', 'left')
            ->where('a.status', 'published')
            ->groupStart()
                ->like('a.title', $term)
                ->orLike('a.summary', $term)
                ->orLike('a.body', $term)
            ->groupEnd()
            ->orderBy('a.published_at', 'DESC')
            ->get($limit, $offset)
            ->getResultArray();
    }

    /**
     * Count search matches.
     */
    public function countSearch(string $term): int
    {
        return $this->db->table('articles a')
            ->where('a.status', 'published')
            ->groupStart()
                ->like('a.title', $term)
                ->orLike('a.summary', $term)
                ->orLike('a.body', $term)
            ->groupEnd()
            ->countAllResults();
    }

    /**
     * Generate URL-friendly unique slug.
     */
    public function makeUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = trim((string) preg_replace('/[^a-z0-9]+/', '-', strtolower($title)), '-');
        $base = substr($base !== '' ? $base : 'article', 0, 200);
        $slug = $base;
        $n    = 2;

        while (true) {
            $builder = $this->db->table('articles')->where('slug', $slug);
            if ($ignoreId) {
                $builder->where('id !=', $ignoreId);
            }
            if ($builder->countAllResults() === 0) {
                return $slug;
            }
            $slug = $base . '-' . $n++;
        }
    }

    /** Published articles filtered by category slug and search word (REST API). */
    public function listPublished(string $category, string $term, int $limit, int $offset): array
    {
        return $this->publishedQuery($category, $term)
            ->select('a.id, a.slug, a.title, a.summary AS excerpt, a.image, a.published_at, c.slug AS category')
            ->orderBy('a.published_at', 'DESC')->orderBy('a.id', 'DESC')
            ->get($limit, $offset)->getResultArray();
    }

    public function countPublished(string $category, string $term): int
    {
        return $this->publishedQuery($category, $term)->countAllResults();
    }

    private function publishedQuery(string $category, string $term)
    {
        $builder = $this->db->table('articles a')
            ->join('categories c', 'c.id = a.category_id', 'left')
            ->where('a.status', 'published');
        if ($category !== '') {
            $builder->where('c.slug', $category);
        }
        if ($term !== '') {
            $builder->groupStart()->like('a.title', $term)->orLike('a.summary', $term)->orLike('a.body', $term)->groupEnd();
        }
        return $builder;
    }

    /** Validation rules shared by the admin form and the REST API. */
    public function inputErrors(array $data): array
    {
        $errors = [];
        if (mb_strlen($data['title']) < 5 || mb_strlen($data['title']) > 255) {
            $errors['title'] = 'Title must be 5 to 255 characters.';
        }
        if (!$this->db->table('categories')->where('id', (int) $data['category_id'])->countAllResults()) {
            $errors['category_id'] = 'Choose a category.';
        }
        if (mb_strlen($data['summary']) < 10 || mb_strlen($data['summary']) > 500) {
            $errors['summary'] = 'Summary must be 10 to 500 characters.';
        }
        if (mb_strlen($data['body']) < 20) {
            $errors['body'] = 'Article text must be at least 20 characters.';
        }
        return $errors;
    }

    public function deleteWithImage(array $article): void
    {
        $image = (string) $article['image'];
        if (str_starts_with($image, 'uploads/') && is_file(FCPATH . $image)) {
            @unlink(FCPATH . $image);
        }
        $this->delete($article['id']);
    }

    /**
     * Get paginated articles for admin dashboard.
     */
    public function getAdminArticles(int $limit, int $offset = 0, ?int $authorId = null): array
    {
        $builder = $this->db->table('articles a')
            ->select('a.id, a.slug, a.title, a.status, a.is_breaking, a.views, a.created_at, a.published_at, c.name AS category, u.name AS author')
            ->join('categories c', 'c.id = a.category_id', 'left')
            ->join('users u', 'u.id = a.author_id', 'left')
            ->orderBy('a.created_at', 'DESC')
            ->orderBy('a.id', 'DESC');
        if ($authorId) {
            $builder->where('a.author_id', $authorId);
        }
        return $builder->get($limit, $offset)->getResultArray();
    }

    /**
     * Get counts for admin dashboard (total, published, drafts).
     */
    public function getAdminCounts(?int $authorId = null): array
    {
        $mine      = $authorId ? ['author_id' => $authorId] : [];
        $total     = $this->db->table('articles')->where($mine)->countAllResults();
        $published = $this->db->table('articles')->where($mine)->where('status', 'published')->countAllResults();
        return [
            'total'     => $total,
            'published' => $published,
            'drafts'    => $total - $published,
        ];
    }
}

