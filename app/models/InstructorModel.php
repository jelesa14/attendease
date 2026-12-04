
<?php

class InstructorModel extends Model
{
    // Get all instructors or search by name/email
    public function getAllInstructors(string $search = ''): array
    {
        $sql = "SELECT id, full_name, email, created_at, account_status
                FROM users
                WHERE role = 'instructor'
                AND (
                    full_name LIKE :search
                    OR email LIKE :search
                )
                ORDER BY full_name ASC";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':search' => '%' . $search . '%'
        ]);

        return $stmt->fetchAll();
    }

    // Find one instructor by ID
    public function getInstructorById(int $id): ?array
    {
        $sql = "SELECT id, full_name, email, account_status
                FROM users
                WHERE id = :id
                AND role = 'instructor'
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);

        $instructor = $stmt->fetch();

        return $instructor ?: null;
    }

    // Register a new instructor
    public function createInstructor(array $data): bool|string
    {
        $fullName = trim($data['full_name'] ?? '');
        $email = trim($data['email'] ?? '');
        $password = $data['password'] ?? '';

        if ($fullName === '' || $email === '' || $password === '') {
            return 'Please complete all required fields.';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return 'Please enter a valid email address.';
        }

        if (strlen($password) < 8) {
            return 'Password must be at least 8 characters long.';
        }

        $check = $this->db->prepare(
            "SELECT id FROM users WHERE email = :email LIMIT 1"
        );

        $check->execute([':email' => $email]);

        if ($check->fetch()) {
            return 'That email address is already registered.';
        }

        $sql = "INSERT INTO users
                (full_name, email, password, role, account_status)
                VALUES
                (:full_name, :email, :password, 'instructor', 'Active')";

        $stmt = $this->db->prepare($sql);

        try {
            return $stmt->execute([
                ':full_name' => $fullName,
                ':email' => $email,
                ':password' => password_hash(
                    $password,
                    PASSWORD_DEFAULT
                )
            ]);
        } catch (PDOException $e) {
            return 'Unable to register the instructor. Please try again.';
        }
    }

    // Update instructor information
    public function updateInstructor(int $id, array $data): bool|string
    {
        $fullName = trim($data['full_name'] ?? '');
        $email = trim($data['email'] ?? '');
        $password = $data['password'] ?? '';

        if ($fullName === '' || $email === '') {
            return 'Please complete all required fields.';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return 'Please enter a valid email address.';
        }

        if ($password !== '' && strlen($password) < 8) {
            return 'Password must be at least 8 characters long.';
        }

        $check = $this->db->prepare(
            "SELECT id FROM users
             WHERE email = :email
             AND id != :id
             LIMIT 1"
        );

        $check->execute([
            ':email' => $email,
            ':id' => $id
        ]);

        if ($check->fetch()) {
            return 'That email address is already registered.';
        }

        try {
            if ($password !== '') {
                $sql = "UPDATE users
                        SET full_name = :full_name,
                            email = :email,
                            password = :password
                        WHERE id = :id
                        AND role = 'instructor'";

                $stmt = $this->db->prepare($sql);

                return $stmt->execute([
                    ':full_name' => $fullName,
                    ':email' => $email,
                    ':password' => password_hash(
                        $password,
                        PASSWORD_DEFAULT
                    ),
                    ':id' => $id
                ]);
            }

            $sql = "UPDATE users
                    SET full_name = :full_name,
                        email = :email
                    WHERE id = :id
                    AND role = 'instructor'";

            $stmt = $this->db->prepare($sql);

            return $stmt->execute([
                ':full_name' => $fullName,
                ':email' => $email,
                ':id' => $id
            ]);

        } catch (PDOException $e) {
            return 'Unable to update the instructor. Please try again.';
        }
    }

    // Activate or deactivate an instructor
    public function updateInstructorStatus(int $id, string $status): bool
    {
        if (!in_array($status, ['Active', 'Inactive'], true)) {
            return false;
        }

        $sql = "UPDATE users
                SET account_status = :status
                WHERE id = :id
                AND role = 'instructor'";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':status' => $status,
            ':id' => $id
        ]);
    }

    // Safely delete an instructor account
    public function deleteInstructor(int $id): bool|string
    {
        $instructor = $this->getInstructorById($id);

        if (!$instructor) {
            return 'Instructor account not found.';
        }

        // Check whether the instructor has assigned class schedules
        $check = $this->db->prepare(
            "SELECT COUNT(*)
             FROM class_schedules
             WHERE instructor_id = :instructor_id"
        );

        $check->execute([
            ':instructor_id' => $id
        ]);

        if ((int) $check->fetchColumn() > 0) {
            return 'This instructor cannot be deleted because class schedules are assigned to this account. Deactivate the account instead.';
        }

        try {
            $stmt = $this->db->prepare(
                "DELETE FROM users
                 WHERE id = :id
                 AND role = 'instructor'"
            );

            $stmt->execute([':id' => $id]);

            return $stmt->rowCount() > 0
                ? true
                : 'Instructor account not found.';

        } catch (PDOException $e) {
            return 'Unable to delete this instructor because other records may be linked to the account.';
        }
    }
}
