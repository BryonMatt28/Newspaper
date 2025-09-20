<?php  

require_once 'Database.php';
require_once 'User.php';
/**
 * Class for handling Article-related operations.
 * Inherits CRUD methods from the Database class.
 */
class Article extends Database {
    /**
     * Creates a new article.
     * @param string $title The article title.
     * @param string $content The article content.
     * @param int $author_id The ID of the author.
     * @return int The ID of the newly created article.
     */
    public function createArticle($title, $content, $author_id, $image_path = null, $category_id = null) {
        $sql = "INSERT INTO articles (title, content, image_path, author_id, category_id, is_active) VALUES (?, ?, ?, ?, ?, 1)";
        return $this->executeNonQuery($sql, [$title, $content, $image_path, $author_id, $category_id]);
    }

    /**
     * Retrieves articles from the database.
     * @param int|null $id The article ID to retrieve, or null for all articles.
     * @return array
     */
    public function getArticles($id = null) {
        if ($id) {
            $sql = "SELECT * FROM articles WHERE article_id = ?";
            return $this->executeQuerySingle($sql, [$id]);
        }
        $sql = "SELECT articles.*, school_publication_users.username, school_publication_users.is_admin, categories.name as category_name 
                FROM articles 
                JOIN school_publication_users ON articles.author_id = school_publication_users.user_id 
                LEFT JOIN categories ON articles.category_id = categories.category_id
                ORDER BY articles.created_at DESC";

        return $this->executeQuery($sql);
    }

    public function getActiveArticles($id = null) {
        if ($id) {
            $sql = "SELECT * FROM articles WHERE article_id = ?";
            return $this->executeQuerySingle($sql, [$id]);
        }
        $sql = "SELECT articles.*, school_publication_users.username, school_publication_users.is_admin, categories.name as category_name 
                FROM articles 
                JOIN school_publication_users ON articles.author_id = school_publication_users.user_id 
                LEFT JOIN categories ON articles.category_id = categories.category_id
                WHERE is_active = 1 ORDER BY articles.created_at DESC";
                
        return $this->executeQuery($sql);
    }


    public function getArticlesByUserID($user_id) {
        $sql = "SELECT articles.*, school_publication_users.username, school_publication_users.is_admin, categories.name as category_name 
                FROM articles 
                JOIN school_publication_users ON articles.author_id = school_publication_users.user_id
                LEFT JOIN categories ON articles.category_id = categories.category_id
                WHERE author_id = ? ORDER BY articles.created_at DESC";
        return $this->executeQuery($sql, [$user_id]);
    }

    /**
     * Updates an article.
     * @param int $id The article ID to update.
     * @param string $title The new title.
     * @param string $content The new content.
     * @return int The number of affected rows.
     */
    public function updateArticle($id, $title, $content, $image_path = null, $category_id = null) {
        if ($image_path) {
            $sql = "UPDATE articles SET title = ?, content = ?, image_path = ?, category_id = ? WHERE article_id = ?";
            return $this->executeNonQuery($sql, [$title, $content, $image_path, $category_id, $id]);
        }
        $sql = "UPDATE articles SET title = ?, content = ?, category_id = ? WHERE article_id = ?";
        return $this->executeNonQuery($sql, [$title, $content, $category_id, $id]);
    }

    public function getArticleById($id) {
        $sql = "SELECT * FROM articles WHERE article_id = ?";
        return $this->executeQuerySingle($sql, [$id]);
    }

    // Notifications and edit-request helpers
    public function createNotification($userId, $message) {
        $sql = "INSERT INTO notifications (user_id, message) VALUES (?, ?)";
        return $this->executeNonQuery($sql, [$userId, $message]);
    }

    public function createEditRequest($articleId, $requesterId, $ownerId, $message) {
        $sql = "INSERT INTO edit_requests (article_id, requester_id, owner_id, message) VALUES (?, ?, ?, ?)";
        return $this->executeNonQuery($sql, [$articleId, $requesterId, $ownerId, $message]);
    }

    public function getEditRequestById($requestId) {
        $sql = "SELECT * FROM edit_requests WHERE request_id = ?";
        return $this->executeQuerySingle($sql, [$requestId]);
    }

    public function setEditRequestStatus($requestId, $status) {
        $sql = "UPDATE edit_requests SET status = ? WHERE request_id = ?";
        return $this->executeNonQuery($sql, [$status, $requestId]);
    }

    public function grantSharedAccess($articleId, $userId, $grantedBy) {
        $sql = "INSERT IGNORE INTO article_shared_access (article_id, user_id, granted_by) VALUES (?, ?, ?)";
        return $this->executeNonQuery($sql, [$articleId, $userId, $grantedBy]);
    }
    
    /**
     * Toggles the visibility (is_active status) of an article.
     * This operation is restricted to admin users only.
     * @param int $id The article ID to update.
     * @param bool $is_active The new visibility status.
     * @return int The number of affected rows.
     */
    public function updateArticleVisibility($id, $is_active) {
        $userModel = new User();
        if (!$userModel->isAdmin()) {
            return 0;
        }
        $sql = "UPDATE articles SET is_active = ? WHERE article_id = ?";
        return $this->executeNonQuery($sql, [(int)$is_active, $id]);
    }


    /**
     * Deletes an article.
     * @param int $id The article ID to delete.
     * @return int The number of affected rows.
     */
    public function deleteArticle($id) {
        $sql = "DELETE FROM articles WHERE article_id = ?";
        return $this->executeNonQuery($sql, [$id]);
    }
}
?>