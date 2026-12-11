<?php

// Who may do what. Used by both the web admin and the REST API.

const STAFF_ROLES = ['reporter', 'editor', 'admin'];

/** Editors and admins can publish, and manage every article, category and comment. */
function is_editor(string $role): bool
{
    return $role === 'editor' || $role === 'admin';
}

/** Reporters may change only their own articles, and only while they are drafts. */
function can_edit_article(array $user, array $article): bool
{
    if (is_editor($user['role'])) {
        return true;
    }

    return $user['role'] === 'reporter'
        && (int) $article['author_id'] === (int) $user['id']
        && $article['status'] === 'draft';
}
