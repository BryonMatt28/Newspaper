<?php  

require_once 'Database.php';

/**
 * Class for handling Category-related operations.
 * Inherits CRUD methods from the Database class.
 */
class Category extends Database {
    /**
     * Retrieves categories from the database.
     * @param int|null $id The category ID to retrieve, or null for all categories.
     * @return array
     */
    public function getCategories($id = null) {
        if ($id) {
            $sql = "SELECT * FROM categories WHERE category_id = ?";
            return $this->executeQuerySingle($sql, [$id]);
        }
        $sql = "SELECT * FROM categories ORDER BY name ASC";
        return $this->executeQuery($sql);
    }

    /**
     * Gets the count of articles in each category.
     * @return array Categories with article counts.
     */
    public function getCategoriesWithArticleCount() {
        $sql = "SELECT c.*, COUNT(a.article_id) as article_count 
                FROM categories c 
                LEFT JOIN articles a ON c.category_id = a.category_id 
                GROUP BY c.category_id 
                ORDER BY c.name ASC";
        return $this->executeQuery($sql);
    }
}
?>
