
<?php

class SectionModel extends Model
{
    // Get all sections and their courses
    public function getAllSections(string $search = ''): array
    {
        $sql = "SELECT
                    s.id,
                    s.section_name,
                    s.course_id,
                    c.course_code,
                    c.course_name
                FROM sections s
                LEFT JOIN courses c ON c.id = s.course_id
                WHERE s.section_name LIKE :search
                   OR c.course_code LIKE :search
                   OR c.course_name LIKE :search
                ORDER BY s.section_name ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':search' => '%' . $search . '%'
        ]);

        return $stmt->fetchAll();
    }

    // Get one section
    public function getSectionById(int $id): ?array
    {
        $sql = "SELECT id, section_name, course_id
                FROM sections
                WHERE id = :id
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);

        $section = $stmt->fetch();

        return $section ?: null;
    }

    // Get available courses
    public function getAllCourses(): array
    {
        $sql = "SELECT id, course_code, course_name
                FROM courses
                ORDER BY course_name ASC";

        return $this->db->query($sql)->fetchAll();
    }

    // Create section
    public function createSection(array $data): bool|string
    {
        $sectionName = strtoupper(trim($data['section_name'] ?? ''));
        $courseId = (int)($data['course_id'] ?? 0);

        if ($sectionName === '' || $courseId <= 0) {
            return 'Please complete all required fields.';
        }

        $courseCheck = $this->db->prepare(
            "SELECT id FROM courses WHERE id = :id LIMIT 1"
        );
        $courseCheck->execute([':id' => $courseId]);

        if (!$courseCheck->fetch()) {
            return 'Please select a valid course.';
        }

        $check = $this->db->prepare(
            "SELECT id FROM sections
             WHERE section_name = :section_name
             AND course_id = :course_id
             LIMIT 1"
        );

        $check->execute([
            ':section_name' => $sectionName,
            ':course_id' => $courseId
        ]);

        if ($check->fetch()) {
            return 'This section is already registered under the selected course.';
        }

        try {
            $sql = "INSERT INTO sections (section_name, course_id)
                    VALUES (:section_name, :course_id)";

            $stmt = $this->db->prepare($sql);

            return $stmt->execute([
                ':section_name' => $sectionName,
                ':course_id' => $courseId
            ]);

        } catch (PDOException $e) {
            return 'Unable to register the section. Please try again.';
        }
    }

    // Update section
    public function updateSection(int $id, array $data): bool|string
    {
        $sectionName = strtoupper(trim($data['section_name'] ?? ''));
        $courseId = (int)($data['course_id'] ?? 0);

        if ($sectionName === '' || $courseId <= 0) {
            return 'Please complete all required fields.';
        }

        $courseCheck = $this->db->prepare(
            "SELECT id FROM courses WHERE id = :id LIMIT 1"
        );
        $courseCheck->execute([':id' => $courseId]);

        if (!$courseCheck->fetch()) {
            return 'Please select a valid course.';
        }

        $check = $this->db->prepare(
            "SELECT id FROM sections
             WHERE section_name = :section_name
             AND course_id = :course_id
             AND id != :id
             LIMIT 1"
        );

        $check->execute([
            ':section_name' => $sectionName,
            ':course_id' => $courseId,
            ':id' => $id
        ]);

        if ($check->fetch()) {
            return 'This section is already registered under the selected course.';
        }

        try {
            $sql = "UPDATE sections
                    SET section_name = :section_name,
                        course_id = :course_id
                    WHERE id = :id";

            $stmt = $this->db->prepare($sql);

            return $stmt->execute([
                ':section_name' => $sectionName,
                ':course_id' => $courseId,
                ':id' => $id
            ]);

        } catch (PDOException $e) {
            return 'Unable to update the section. Please try again.';
        }
    }

    // Safely delete section
    public function deleteSection(int $id): bool|string
    {
        $section = $this->getSectionById($id);

        if (!$section) {
            return 'Section not found.';
        }

        // Check student enrollments
        $checkEnrollments = $this->db->prepare(
            "SELECT COUNT(*)
             FROM enrollments
             WHERE section_id = :section_id"
        );

        $checkEnrollments->execute([
            ':section_id' => $id
        ]);

        // Check class schedules
        $checkSchedules = $this->db->prepare(
            "SELECT COUNT(*)
             FROM class_schedules
             WHERE section_id = :section_id"
        );

        $checkSchedules->execute([
            ':section_id' => $id
        ]);

        if (
            (int)$checkEnrollments->fetchColumn() > 0 ||
            (int)$checkSchedules->fetchColumn() > 0
        ) {
            return 'This section cannot be deleted because student enrollments or class schedules are linked to it. Remove or reassign those records first.';
        }

        try {
            $stmt = $this->db->prepare(
                "DELETE FROM sections WHERE id = :id"
            );

            $stmt->execute([':id' => $id]);

            return $stmt->rowCount() > 0
                ? true
                : 'Section not found.';

        } catch (PDOException $e) {
            return 'Unable to delete this section because other records may be linked to it.';
        }
    }
}
