<?php 
class Authmiddleware {
    public function handle(): bool {
        // Check if the user is authenticated
        if (isset($_SESSION['user_id'])) {
            return true; // User is authenticated
        } else {
            return false; // User is not authenticated
        }
    }
    
}