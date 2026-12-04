
<?php

require_once __DIR__ . '/../core/Database.php';

class User extends Model
{
    public function __construct()
    {
        $this->db = Database::connect();
    }

    // Find a user by email
    public function findByEmail(string $email): ?array
    {
        $sql = "SELECT *
                FROM users
                WHERE email = :email
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':email' => $email]);

        $user = $stmt->fetch();

        return $user ?: null;
    }

    // Find a user by ID
    public function findById(int $id): ?array
    {
        $sql = "SELECT *
                FROM users
                WHERE id = :id
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);

        $user = $stmt->fetch();

        return $user ?: null;
    }

    // Create a new user
    public function create(array $data): bool
    {
        $sql = "INSERT INTO users
                (full_name, email, password, role, account_status)
                VALUES
                (:full_name, :email, :password, :role, 'Active')";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':full_name' => $data['full_name'],
            ':email' => $data['email'],
            ':password' => password_hash(
                $data['password'],
                PASSWORD_DEFAULT
            ),
            ':role' => $data['role']
        ]);
    }
}
