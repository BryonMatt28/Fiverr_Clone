<?php  
/**
 * Class for handling Category-related operations.
 * Inherits CRUD methods from the Database class.
 */
class Category extends Database {
    
    /**
     * Create a new category (admin function)
     * Used by administrators to add new service categories like Technology, Design, etc.
     * @param string $category_name The name of the new category
     * @param string $category_description Optional description of the category
     * @return bool True on success, false on failure
     */
    public function createCategory($category_name, $category_description = '') {
        $sql = "INSERT INTO categories (category_name, category_description) VALUES (?, ?)";
        try {
            $this->executeNonQuery($sql, [$category_name, $category_description]);
            return true;
        } catch (\PDOException $e) {
            return false;
        }
    }

    /**
     * Retrieves Categories from the database.
     * @param int|null $id The Category ID to retrieve, or null for all Categories.
     * @return array
     */
    public function getCategories($id = null) {
        if ($id) {
            $sql = "SELECT * FROM categories WHERE category_id = ? AND is_active = 1";
            return $this->executeQuerySingle($sql, [$id]);
        }
        $sql = "SELECT * FROM categories WHERE is_active = 1 ORDER BY category_name ASC";
        return $this->executeQuery($sql);
    }

    /**
     * Updates a Category.
     * @param int $id The Category ID to update.
     * @param string $category_name The new category name.
     * @param string $category_description The new category description.
     * @return bool True on success, false on failure.
     */
    public function updateCategory($id, $category_name, $category_description = '') {
        $sql = "UPDATE categories SET category_name = ?, category_description = ? WHERE category_id = ?";
        try {
            $this->executeNonQuery($sql, [$category_name, $category_description, $id]);
            return true;
        } catch (\PDOException $e) {
            return false;
        }
    }

    /**
     * Deletes a Category (soft delete by setting is_active to false).
     * @param int $id The Category ID to delete.
     * @return bool True on success, false on failure.
     */
    public function deleteCategory($id) {
        $sql = "UPDATE categories SET is_active = 0 WHERE category_id = ?";
        try {
            $this->executeNonQuery($sql, [$id]);
            return true;
        } catch (\PDOException $e) {
            return false;
        }
    }

    /**
     * Gets categories with their subcategories count.
     * @return array
     */
    public function getCategoriesWithSubcategoryCount() {
        $sql = "SELECT c.*, COUNT(s.subcategory_id) as subcategory_count 
                FROM categories c 
                LEFT JOIN subcategories s ON c.category_id = s.category_id AND s.is_active = 1
                WHERE c.is_active = 1 
                GROUP BY c.category_id 
                ORDER BY c.category_name ASC";
        return $this->executeQuery($sql);
    }
}
?>
