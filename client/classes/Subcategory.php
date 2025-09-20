<?php  
/**
 * Class for handling Subcategory-related operations.
 * Inherits CRUD methods from the Database class.
 */
class Subcategory extends Database {
    
    /**
     * Creates a new Subcategory.
     * @param int $category_id The parent category ID.
     * @param string $subcategory_name The subcategory name.
     * @param string $subcategory_description The subcategory description.
     * @return bool True on success, false on failure.
     */
    public function createSubcategory($category_id, $subcategory_name, $subcategory_description = '') {
        $sql = "INSERT INTO subcategories (category_id, subcategory_name, subcategory_description) VALUES (?, ?, ?)";
        try {
            $this->executeNonQuery($sql, [$category_id, $subcategory_name, $subcategory_description]);
            return true;
        } catch (\PDOException $e) {
            return false;
        }
    }

    /**
     * Get subcategories from database
     * Used for navbar dropdown and general subcategory retrieval
     * @param int|null $id The Subcategory ID to retrieve, or null for all Subcategories
     * @param int|null $category_id Filter by category ID (used by navbar dropdown)
     * @return array Array of subcategories with category information
     */
    public function getSubcategories($id = null, $category_id = null) {
        if ($id) {
            // Get a specific subcategory by ID
            $sql = "SELECT s.*, c.category_name 
                    FROM subcategories s 
                    JOIN categories c ON s.category_id = c.category_id 
                    WHERE s.subcategory_id = ? AND s.is_active = 1";
            return $this->executeQuerySingle($sql, [$id]);
        }
        
        if ($category_id) {
            // Get all subcategories for a specific category (for navbar dropdown)
            $sql = "SELECT s.*, c.category_name 
                    FROM subcategories s 
                    JOIN categories c ON s.category_id = c.category_id 
                    WHERE s.category_id = ? AND s.is_active = 1 
                    ORDER BY s.subcategory_name ASC";
            return $this->executeQuery($sql, [$category_id]);
        }
        
        // Get all subcategories grouped by category
        $sql = "SELECT s.*, c.category_name 
                FROM subcategories s 
                JOIN categories c ON s.category_id = c.category_id 
                WHERE s.is_active = 1 
                ORDER BY c.category_name ASC, s.subcategory_name ASC";
        return $this->executeQuery($sql);
    }

    /**
     * Updates a Subcategory.
     * @param int $id The Subcategory ID to update.
     * @param int $category_id The parent category ID.
     * @param string $subcategory_name The new subcategory name.
     * @param string $subcategory_description The new subcategory description.
     * @return bool True on success, false on failure.
     */
    public function updateSubcategory($id, $category_id, $subcategory_name, $subcategory_description = '') {
        $sql = "UPDATE subcategories SET category_id = ?, subcategory_name = ?, subcategory_description = ? WHERE subcategory_id = ?";
        try {
            $this->executeNonQuery($sql, [$category_id, $subcategory_name, $subcategory_description, $id]);
            return true;
        } catch (\PDOException $e) {
            return false;
        }
    }

    /**
     * Deletes a Subcategory (soft delete by setting is_active to false).
     * @param int $id The Subcategory ID to delete.
     * @return bool True on success, false on failure.
     */
    public function deleteSubcategory($id) {
        $sql = "UPDATE subcategories SET is_active = 0 WHERE subcategory_id = ?";
        try {
            $this->executeNonQuery($sql, [$id]);
            return true;
        } catch (\PDOException $e) {
            return false;
        }
    }

    /**
     * Gets subcategories grouped by category.
     * @return array
     */
    public function getSubcategoriesGroupedByCategory() {
        $sql = "SELECT c.category_id, c.category_name, 
                       s.subcategory_id, s.subcategory_name, s.subcategory_description
                FROM categories c 
                LEFT JOIN subcategories s ON c.category_id = s.category_id AND s.is_active = 1
                WHERE c.is_active = 1 
                ORDER BY c.category_name ASC, s.subcategory_name ASC";
        return $this->executeQuery($sql);
    }
}
?>
