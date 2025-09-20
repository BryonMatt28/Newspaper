<?php  

require_once 'Database.php';
require_once 'User.php';
/**
 * Class for handling Article-related operations.
 * Inherits CRUD methods from the Database class.
 */
class Article extends Database {
    /**
     * Creates a new article with optional category assignment.
     * This method allows students to create articles and assign them to categories.
     * 
     * @param string $title The article title
     * @param string $content The article content
     * @param int $author_id The ID of the author (student)
     * @param string|null $image_path Optional path to uploaded image
     * @param int|null $category_id Optional category ID - allows students to add categories to articles
     * @return int The ID of the newly created article, or false on failure
     */
    public function createArticle($title, $content, $author_id, $image_path = null, $category_id = null) {
        // SQL query to insert article with category_id field
        // is_active = 0 means the article is pending admin approval
        $sql = "INSERT INTO articles (title, content, image_path, author_id, category_id, is_active) VALUES (?, ?, ?, ?, ?, 0)";
        // Execute query with all parameters including the optional category_id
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

    public function getArticleWithAuthorById($id) {
        $sql = "SELECT a.*, u.username, u.is_admin FROM articles a
                JOIN school_publication_users u ON a.author_id = u.user_id
                WHERE a.article_id = ?";
        return $this->executeQuerySingle($sql, [$id]);
    }

    public function userHasEditAccess($article_id, $user_id) {
        // Owner can edit
        $sql = "SELECT COUNT(*) AS c FROM articles WHERE article_id = ? AND author_id = ?";
        $row = $this->executeQuerySingle($sql, [$article_id, $user_id]);
        if ($row && (int)$row['c'] > 0) { return true; }
        // Shared access
        $sql2 = "SELECT COUNT(*) AS c FROM article_shared_access WHERE article_id = ? AND user_id = ?";
        $row2 = $this->executeQuerySingle($sql2, [$article_id, $user_id]);
        return $row2 && (int)$row2['c'] > 0;
    }

    public function getSharedArticlesForUser($user_id) {
        $sql = "SELECT a.*, u.username, u.is_admin, c.name as category_name FROM articles a 
                JOIN article_shared_access s ON s.article_id = a.article_id
                JOIN school_publication_users u ON a.author_id = u.user_id
                LEFT JOIN categories c ON a.category_id = c.category_id
                WHERE s.user_id = ? ORDER BY a.created_at DESC";
        return $this->executeQuery($sql, [$user_id]);
    }

    public function getPendingEditRequestsForOwner($owner_id) {
        $sql = "SELECT r.request_id, r.article_id, r.requester_id, r.message, r.created_at, a.title, u.username AS requester_username
                FROM edit_requests r
                JOIN articles a ON a.article_id = r.article_id
                JOIN school_publication_users u ON u.user_id = r.requester_id
                WHERE r.owner_id = ? AND r.status = 'pending'
                ORDER BY r.created_at DESC";
        return $this->executeQuery($sql, [$owner_id]);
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

    // Cross-cutting helpers for notifications and edit requests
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

    // Notifications
    public function getUnreadNotificationCount($userId) {
        $sql = "SELECT COUNT(*) AS c FROM notifications WHERE user_id = ? AND is_read = 0";
        $row = $this->executeQuerySingle($sql, [$userId]);
        return $row ? (int)$row['c'] : 0;
    }

    public function getRecentNotifications($userId, $limit = 10) {
        $limit = (int)$limit;
        $sql = "SELECT notification_id, message, is_read, created_at FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT $limit";
        return $this->executeQuery($sql, [$userId]);
    }

    public function markAllNotificationsRead($userId) {
        $sql = "UPDATE notifications SET is_read = 1 WHERE user_id = ? AND is_read = 0";
        return $this->executeNonQuery($sql, [$userId]);
    }
}
?>