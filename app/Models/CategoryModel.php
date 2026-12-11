<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table            = 'categories';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'name',
        'slug',
    ];

    // Dates
    protected $useTimestamps = false;

    /**
     * All categories as slug => name, in menu order.
     */
    public function getCachedCategories(): array
    {
        static $cache = null;
        if ($cache === null) {
            $rows = $this->db->query("SELECT slug, name FROM categories
                                      ORDER BY FIELD(slug, 'world', 'technology', 'business', 'education', 'sports'), name")
                ->getResultArray();
            $cache = array_column($rows, 'name', 'slug');
        }
        return $cache;
    }

    /**
     * Human-readable category name by slug.
     */
    public function getCategoryName(string $slug): string
    {
        $categories = $this->getCachedCategories();
        return $categories[$slug] ?? ucfirst($slug);
    }

    /**
     * Category list with article counts for admin management.
     */
    public function getCategoriesWithCount(): array
    {
        return $this->db->table('categories c')
            ->select('c.id, c.name, c.slug, COUNT(a.id) AS articles')
            ->join('articles a', 'a.category_id = c.id', 'left')
            ->groupBy('c.id, c.name, c.slug')
            ->orderBy('c.name', 'ASC')
            ->get()
            ->getResultArray();
    }

    /**
     * Check if a category has any articles associated with it.
     */
    public function hasArticles(int $categoryId): bool
    {
        return $this->db->table('articles')
            ->where('category_id', $categoryId)
            ->countAllResults() > 0;
    }
}

