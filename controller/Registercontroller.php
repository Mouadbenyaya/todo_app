<?php 
class Registercontroller {
    private Query $query;
    public function __construct(Query $query) {
        $this->query = $query;
    }
    public function register(string $name, string $email, string $password): bool {
        // Check if the email already exists
        $existingUser = $this->query->select('users', ['id'], ['email' => $email]);
        if (!empty($existingUser)) {
            throw new Exception("Email already registered.");
        }

        // Hash the password before storing
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

        // Insert the new user into the database
        return $this->query->insert('users', [
            'name' => $name,
            'email' => $email,
            'password' => $hashedPassword
        ]);
    }
}