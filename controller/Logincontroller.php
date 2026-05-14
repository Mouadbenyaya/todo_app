<?php 
class Logincontroller {
    private Query $query;
    public function __construct(Query $query) {
        $this->query = $query;
    }

    public function login(string $email, string $password): array {
        // Fetch the user by email
        $user = $this->query->select('users', ['id', 'password'], ['email' => $email]);
        if (empty($user)) {
            throw new Exception("Email not found.");
        }

        // Verify the password
        if (password_verify($password, $user[0]['password'])) {
            // Password is correct, return user data
            return $user[0];
        } else {
            throw new Exception("Incorrect password.");
        }
    }

    public function isAuthenticated(): bool {
        // Check if the user is authenticated (this is a placeholder, implement your logic)
        return isset($_SESSION['user_id']);
    }
    public function logout(): void {
        // Clear the session or token to log out the user
        session_destroy();
    }
}