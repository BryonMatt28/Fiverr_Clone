<?php  
/**
 * Class for handling Offer-related operations.
 * Inherits CRUD methods from the Database class.
 */
class Offer extends Database {

    public function createOffer($user_id, $description, $proposal_id) {
        $sql = "INSERT INTO offers (user_id, description, proposal_id) VALUES (?, ?, ?)";
        return $this->executeNonQuery($sql, [$user_id, $description, $proposal_id]);
    }

    /**
     * ============================================================================
     * FEATURE 1: ONE-TIME OFFER SUBMISSION CHECK
     * ============================================================================
     * REQUIREMENT: A client should be allowed to submit an offer to a freelancer's 
     * proposal ONLY ONCE. If a client already submitted a proposal there should be 
     * an error prompt showing on page.
     * 
     * IMPLEMENTATION: This method checks if a user has already submitted an offer 
     * to a specific proposal. This prevents duplicate offers and ensures the 
     * "one offer per proposal" rule.
     * 
     * DATABASE SUPPORT: The offers table has a UNIQUE constraint on (user_id, proposal_id)
     * which prevents duplicate entries at the database level as well.
     * 
     * @param int $user_id The ID of the user (client)
     * @param int $proposal_id The ID of the proposal
     * @return bool True if user already has an offer, False if this would be their first offer
     */
    public function userHasOfferForProposal($user_id, $proposal_id) {
        // Query to count how many offers this user has for this specific proposal
        // This is the core logic that enforces the "one offer per proposal" rule
        $sql = "SELECT COUNT(*) AS offer_count FROM offers WHERE user_id = ? AND proposal_id = ?";
        $row = $this->executeQuerySingle($sql, [$user_id, $proposal_id]);
        
        // Return true if count > 0 (user already has an offer), false otherwise
        // This boolean result is used by the form handler to show error messages
        return isset($row['offer_count']) && (int)$row['offer_count'] > 0;
    }

    public function getOffers($offer_id = null) {
        if ($offer_id) {
            $sql = "SELECT * FROM offers WHERE offer_id = ?";
            return $this->executeQuerySingle($sql, [$offer_id]);
        }
        $sql = "SELECT 
                    offers.*, fiverr_clone_users.*, 
                    offers.date_added AS offer_date_added
                FROM offers JOIN fiverr_clone_users ON 
                offers.user_id = fiverr_clone_users.user_id 
                ORDER BY offers.date_added DESC";
        return $this->executeQuery($sql);
    }


    public function getOffersByProposalID($proposal_id) {
        $sql = "SELECT 
                    offers.*, fiverr_clone_users.*, 
                    offers.date_added AS offer_date_added 
                FROM offers 
                JOIN fiverr_clone_users ON 
                    offers.user_id = fiverr_clone_users.user_id
                WHERE proposal_id = ? 
                ORDER BY offers.date_added DESC";
        return $this->executeQuery($sql, [$proposal_id]);
    }

    public function updateOffer($description, $offer_id) {
        $sql = "UPDATE offers SET description = ? WHERE offer_id = ?";
        return $this->executeNonQuery($sql, [$description, $offer_id]);
    }
    

    /**
     * Deletes an Offer.
     * @param int $id The Offer ID to delete.
     * @return int The number of affected rows.
     */
    public function deleteOffer($id) {
        $sql = "DELETE FROM offers WHERE offer_id = ?";
        return $this->executeNonQuery($sql, [$id]);
    }
}
?>