
<?php

class CourseModel extends Model
{
    // Get all courses or search by code/name
    public function getAllCourses(string $search = ''): array
    {
        $sql = "SELECT id, course_code, course_name
                FROM courses
                WHERE course_code LIKE :search
                OR course_name LIKE :search
                ORDER BY course_name ASC";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':search' => '%' . $search . '%'
        ]);

        return $stmt->fetchAll();
    }

    // Find one course by ID
    public function getCourseById(int $id): ?array
    {
        $sql = "SELECT id, course_code, course_name
                FROM courses
                WHERE id = :id
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);

        $course = $stmt->fetch();

        return $course ?: null;
    }

    // Create a new course
    public function createCourse(array $data): bool|string
    {
        $courseCode = strtoupper(trim($data['course_code'] ?? ''));
        $courseName = trim($data['course_name'] ?? '');

        if ($courseCode === '' || $courseName === '') {
            return 'Please complete all required fields.';
        }

        $check = $this->db->prepare(
            "SELECT id FROM courses
             WHERE course_code = :course_code
             LIMIT 1"
        );

        $check->execute([':course_code' => $courseCode]);

        if ($check->fetch()) {
            return 'That course code is already registered.';
        }

        try {
            $sql = "INSERT INTO courses (course_code, course_name)
                    VALUES (:course_code, :course_name)";

            $stmt = $this->db->prepare($sql);

            return $stmt->execute([
                ':course_code' => $courseCode,
                ':course_name' => $courseName
            ]);

        } catch (PDOException $e) {
            return 'Unable to register the course. Please try again.';
        }
    }

    // Update course information
    public function updateCourse(int $id, array $data): bool|string
    {
        $courseCode = strtoupper(trim($data['course_code'] ?? ''));
        $courseName = trim($data['course_name'] ?? '');

        if ($courseCode === '' || $courseName === '') {
            return 'Please complete all required fields.';
        }

        $check = $this->db->prepare(
            "SELECT id FROM courses
             WHERE course_code = :course_code
             AND id != :id
             LIMIT 1"
        );

        $check->execute([
            ':course_code' => $courseCode,
            ':id' => $id
        ]);

        if ($check->fetch()) {
            return 'That course code is already registered.';
        }

        try {
            $sql = "UPDATE courses
                    SET course_code = :course_code,
                        course_name = :course_name
                    WHERE id = :id";

            $stmt = $this->db->prepare($sql);

            return $stmt->execute([
                ':course_code' => $courseCode,
                ':course_name' => $courseName,
                ':id' => $id
            ]);

        } catch (PDOException $e) {
            return 'Unable to update the course. Please try again.';
        }
    }
}
