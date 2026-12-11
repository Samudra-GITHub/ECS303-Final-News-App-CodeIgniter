<?php

use App\Models\CategoryModel;

if (!function_exists('time_ago')) {
    /**
     * "25 min ago", "3 hours ago", or a formatted date for older stories.
     */
    function time_ago(string $datetime): string
    {
        $seconds = time() - strtotime($datetime);
        if ($seconds < 3600) {
            $m = max(1, (int) floor($seconds / 60));
            return $m . ' min ago';
        }
        if ($seconds < 86400) {
            $h = (int) floor($seconds / 3600);
            return $h . ($h === 1 ? ' hour ago' : ' hours ago');
        }
        return date('j M Y', strtotime($datetime));
    }
}

if (!function_exists('reading_time')) {
    /**
     * Estimated reading time based on 200 words per minute.
     */
    function reading_time(string $text): string
    {
        $words = str_word_count(strip_tags($text));
        $minutes = max(1, (int) ceil($words / 200));
        return $minutes . ' min read';
    }
}

if (!function_exists('render_body')) {
    /**
     * Split article text at blank lines into <p> paragraphs.
     * Escapes each paragraph for safe HTML.
     */
    function render_body(string $body): string
    {
        $html = '';
        foreach (preg_split('/\R{2,}/', trim($body)) as $para) {
            $trimmed = trim($para);
            if ($trimmed !== '') {
                $html .= '<p>' . nl2br(esc($trimmed)) . '</p>';
            }
        }
        return $html;
    }
}

if (!function_exists('article_url')) {
    /**
     * Generate pretty URL for an article.
     */
    function article_url(array $article): string
    {
        return base_url('article/' . urlencode($article['slug']));
    }
}

if (!function_exists('category_url')) {
    /**
     * Generate URL for a category page.
     */
    function category_url(string $slug): string
    {
        return base_url('category/' . urlencode($slug));
    }
}

if (!function_exists('category_name')) {
    /**
     * Resolve category slug to human name.
     */
    function category_name(string $slug): string
    {
        static $categoryModel = null;
        if ($categoryModel === null) {
            $categoryModel = new CategoryModel();
        }
        return $categoryModel->getCategoryName($slug);
    }
}

if (!function_exists('all_categories')) {
    /**
     * Get all categories as slug => name array.
     */
    function all_categories(): array
    {
        static $categoryModel = null;
        if ($categoryModel === null) {
            $categoryModel = new CategoryModel();
        }
        return $categoryModel->getCachedCategories();
    }
}

if (!function_exists('kicker')) {
    /**
     * Editorial kicker above a headline.
     * Retains kicker and kicker-breaking class names for styling and test compatibility.
     */
    function kicker(array $a): string
    {
        if (!empty($a['is_breaking'])) {
            return '<span class="kicker kicker-breaking">Breaking</span>';
        }
        $cat = $a['category'] ?? '';
        return '<a class="kicker" href="' . esc(category_url($cat)) . '">' . esc(category_name($cat)) . '</a>';
    }
}
