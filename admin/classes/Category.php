<?php  

require_once 'Database.php';

/**
 * Class for handling Category-related operations.
 * Inherits CRUD methods from the Database class.
 * 
 * This class provides functionality for admins to manage article categories
 * such as News Reports, Editorials, Opinion, Sports, etc.
 */
class Category extends Database {
    /**
     * Creates a new category in the database.
     * This method is used by admins to add new categories to the system.
     * 
     * @param string $name The category name (e.g., "News Reports", "Editorials")
     * @param string $description Optional description of the category
     * @return int The ID of the newly created category, or false on failure
     */
    public function createCategory($name, $description = null) {
        // SQL query to insert a new category into the categories table
        $sql = "INSERT INTO categories (name, description) VALUES (?, ?)";
        // Execute the query with the provided name and description
        return $this->executeNonQuery($sql, [$name, $description]);
    }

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
     * Updates a category.
     * @param int $id The category ID to update.
     * @param string $name The new name.
     * @param string $description The new description.
     * @return int The number of affected rows.
     */
    public function updateCategory($id, $name, $description = null) {
        $sql = "UPDATE categories SET name = ?, description = ? WHERE category_id = ?";
        return $this->executeNonQuery($sql, [$name, $description, $id]);
    }

    /**
     * Deletes a category.
     * @param int $id The category ID to delete.
     * @return int The number of affected rows.
     */
    public function deleteCategory($id) {
        $sql = "DELETE FROM categories WHERE category_id = ?";
        return $this->executeNonQuery($sql, [$id]);
    }

    /**
     * Checks if a category name already exists.
     * @param string $name The category name to check.
     * @param int $exclude_id Optional category ID to exclude from check (for updates).
     * @return bool True if name exists, false otherwise.
     */
    public function categoryNameExists($name, $exclude_id = null) {
        if ($exclude_id) {
            $sql = "SELECT COUNT(*) AS count FROM categories WHERE name = ? AND category_id != ?";
            $result = $this->executeQuerySingle($sql, [$name, $exclude_id]);
        } else {
            $sql = "SELECT COUNT(*) AS count FROM categories WHERE name = ?";
            $result = $this->executeQuerySingle($sql, [$name]);
        }
        return $result && $result['count'] > 0;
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
