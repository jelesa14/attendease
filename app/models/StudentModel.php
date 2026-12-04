
<?php

class StudentModel extends Model
{
    // Get all students or search by name/email
    public function getAllStudents(string $search = ''): array
    {
        $sql = "SELECT id, full_name, email, created_at, account_status
                FROM users
                WHERE role = 'student'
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

    // Find one student by ID
    public function getStudentById(int $id): ?array
    {
        $sql = "SELECT id, full_name, email, account_status
                FROM users
                WHERE id = :id
                AND role = 'student'
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);

        $student = $stmt->fetch();

        return $student ?: null;
    }

    // Update student information
    public function updateStudent(int $id, array $data): bool|string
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
                        AND role = 'student'";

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
                    AND role = 'student'";

            $stmt = $this->db->prepare($sql);

            return $stmt->execute([
                ':full_name' => $fullName,
                ':email' => $email,
                ':id' => $id
            ]);

        } catch (PDOException $e) {
            return 'Unable to update the student. Please try again.';
        }
    }

    // Change student account status
    public function updateStudentStatus(int $id, string $status): bool
    {
        if (!in_array($status, ['Active', 'Inactive'], true)) {
            return false;
        }

        $sql = "UPDATE users
                SET account_status = :status
                WHERE id = :id
                AND role = 'student'";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':status' => $status,
            ':id' => $id
        ]);
    }

    // Safely delete a student account
    public function deleteStudent(int $id): bool|string
    {
        $student = $this->getStudentById($id);

        if (!$student) {
            return 'Student account not found.';
        }

        try {
            // Check whether the student has related records
            $relatedTables = [
                'enrollments' => 'student_id',
                'daily_attendance' => 'student_id',
                'class_attendance' => 'student_id'
            ];

            foreach ($relatedTables as $table => $column) {
                $sql = "SELECT COUNT(*)
                        FROM {$table}
                        WHERE {$column} = :student_id";

                $stmt = $this->db->prepare($sql);

                $stmt->execute([
                    ':student_id' => $id
                ]);

                if ((int) $stmt->fetchColumn() > 0) {
                    return 'This student cannot be deleted because enrollment or attendance records are linked to the account. You can deactivate the account instead.';
                }
            }

            // Delete only accounts with no related records
            $stmt = $this->db->prepare(
                "DELETE FROM users
                 WHERE id = :id
                 AND role = 'student'"
            );

            return $stmt->execute([':id' => $id]);

        } catch (PDOException $e) {
            return 'Unable to delete this student. The account may be linked to other records.';
        }
    }

    // Get all courses
    public function getAllCourses(): array
    {
        $sql = "SELECT id, course_code, course_name
                FROM courses
                ORDER BY course_name ASC";

        return $this->db->query($sql)->fetchAll();
    }

    // Get all sections
    public function getAllSections(): array
    {
        $sql = "SELECT
                    s.id,
                    s.section_name,
                    c.course_name
                FROM sections s
                LEFT JOIN courses c ON c.id = s.course_id
                ORDER BY s.section_name ASC";

        return $this->db->query($sql)->fetchAll();
    }

    // Register a new student account
    public function createStudent(array $data): bool|string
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
                (:full_name, :email, :password, 'student', 'Active')";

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
            return 'Unable to register the student. Please check the information.';
        }
    }
}
