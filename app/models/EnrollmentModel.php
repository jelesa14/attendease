
<?php

class EnrollmentModel extends Model
{
    // Get all enrollments or search
    public function getAllEnrollments(string $search = ''): array
    {
        $sql = "SELECT
                    e.id,
                    e.student_id,
                    e.subject_id,
                    e.section_id,
                    u.full_name AS student_name,
                    u.email AS student_email,
                    s.subject_code,
                    s.subject_name,
                    sec.section_name
                FROM enrollments e
                INNER JOIN users u ON e.student_id = u.id
                INNER JOIN subjects s ON e.subject_id = s.id
                INNER JOIN sections sec ON e.section_id = sec.id
                WHERE u.full_name LIKE :student_search
                   OR u.email LIKE :email_search
                   OR s.subject_code LIKE :code_search
                   OR s.subject_name LIKE :subject_search
                   OR sec.section_name LIKE :section_search
                ORDER BY u.full_name ASC, s.subject_code ASC";

        $keyword = '%' . $search . '%';

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':student_search' => $keyword,
            ':email_search' => $keyword,
            ':code_search' => $keyword,
            ':subject_search' => $keyword,
            ':section_search' => $keyword
        ]);

        return $stmt->fetchAll();
    }

    // Get one enrollment
    public function getEnrollmentById(int $id): ?array
    {
        $sql = "SELECT
                    id,
                    student_id,
                    subject_id,
                    section_id
                FROM enrollments
                WHERE id = :id
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);

        $enrollment = $stmt->fetch();

        return $enrollment ?: null;
    }

    // Get active students
    public function getAllStudents(): array
    {
        $sql = "SELECT id, full_name, email
                FROM users
                WHERE role = 'student'
                AND account_status = 'Active'
                ORDER BY full_name ASC";

        return $this->db->query($sql)->fetchAll();
    }

    // Get all subjects
    public function getAllSubjects(): array
    {
        $sql = "SELECT id, subject_code, subject_name
                FROM subjects
                ORDER BY subject_code ASC";

        return $this->db->query($sql)->fetchAll();
    }

    // Get all sections
    public function getAllSections(): array
    {
        $sql = "SELECT id, section_name
                FROM sections
                ORDER BY section_name ASC";

        return $this->db->query($sql)->fetchAll();
    }

    // Create an enrollment
    public function createEnrollment(array $data): bool|string
    {
        $studentId = (int) ($data['student_id'] ?? 0);
        $subjectId = (int) ($data['subject_id'] ?? 0);
        $sectionId = (int) ($data['section_id'] ?? 0);

        if ($studentId <= 0 || $subjectId <= 0 || $sectionId <= 0) {
            return 'Please complete all required fields.';
        }

        // Verify active student
        $studentCheck = $this->db->prepare(
            "SELECT id FROM users
             WHERE id = :id
             AND role = 'student'
             AND account_status = 'Active'
             LIMIT 1"
        );

        $studentCheck->execute([':id' => $studentId]);

        if (!$studentCheck->fetch()) {
            return 'Please select an active student.';
        }

        // Verify subject
        $subjectCheck = $this->db->prepare(
            "SELECT id FROM subjects WHERE id = :id LIMIT 1"
        );

        $subjectCheck->execute([':id' => $subjectId]);

        if (!$subjectCheck->fetch()) {
            return 'The selected subject does not exist.';
        }

        // Verify section
        $sectionCheck = $this->db->prepare(
            "SELECT id FROM sections WHERE id = :id LIMIT 1"
        );

        $sectionCheck->execute([':id' => $sectionId]);

        if (!$sectionCheck->fetch()) {
            return 'The selected section does not exist.';
        }

        // Prevent duplicate subject enrollment
        $duplicateCheck = $this->db->prepare(
            "SELECT id FROM enrollments
             WHERE student_id = :student_id
             AND subject_id = :subject_id
             LIMIT 1"
        );

        $duplicateCheck->execute([
            ':student_id' => $studentId,
            ':subject_id' => $subjectId
        ]);

        if ($duplicateCheck->fetch()) {
            return 'This student is already enrolled in that subject.';
        }

        try {
            $sql = "INSERT INTO enrollments
                    (student_id, subject_id, section_id)
                    VALUES
                    (:student_id, :subject_id, :section_id)";

            $stmt = $this->db->prepare($sql);

            return $stmt->execute([
                ':student_id' => $studentId,
                ':subject_id' => $subjectId,
                ':section_id' => $sectionId
            ]);

        } catch (PDOException $e) {
            return 'Unable to create the enrollment. Please try again.';
        }
    }

    // Update an enrollment
    public function updateEnrollment(int $id, array $data): bool|string
    {
        $enrollment = $this->getEnrollmentById($id);

        if (!$enrollment) {
            return 'Enrollment not found.';
        }

        $studentId = (int) ($data['student_id'] ?? 0);
        $subjectId = (int) ($data['subject_id'] ?? 0);
        $sectionId = (int) ($data['section_id'] ?? 0);

        if ($studentId <= 0 || $subjectId <= 0 || $sectionId <= 0) {
            return 'Please complete all required fields.';
        }

        // Verify active student
        $studentCheck = $this->db->prepare(
            "SELECT id FROM users
             WHERE id = :id
             AND role = 'student'
             AND account_status = 'Active'
             LIMIT 1"
        );

        $studentCheck->execute([':id' => $studentId]);

        if (!$studentCheck->fetch()) {
            return 'Please select an active student.';
        }

        // Verify subject
        $subjectCheck = $this->db->prepare(
            "SELECT id FROM subjects WHERE id = :id LIMIT 1"
        );

        $subjectCheck->execute([':id' => $subjectId]);

        if (!$subjectCheck->fetch()) {
            return 'The selected subject does not exist.';
        }

        // Verify section
        $sectionCheck = $this->db->prepare(
            "SELECT id FROM sections WHERE id = :id LIMIT 1"
        );

        $sectionCheck->execute([':id' => $sectionId]);

        if (!$sectionCheck->fetch()) {
            return 'The selected section does not exist.';
        }

        // Prevent duplicate enrollment
        $duplicateCheck = $this->db->prepare(
            "SELECT id FROM enrollments
             WHERE student_id = :student_id
             AND subject_id = :subject_id
             AND id != :id
             LIMIT 1"
        );

        $duplicateCheck->execute([
            ':student_id' => $studentId,
            ':subject_id' => $subjectId,
            ':id' => $id
        ]);

        if ($duplicateCheck->fetch()) {
            return 'This student is already enrolled in that subject.';
        }

        // Protect attendance linked to the existing enrollment
        $attendanceCheck = $this->db->prepare(
            "SELECT COUNT(*)
             FROM class_attendance ca
             INNER JOIN class_schedules cs
                ON ca.schedule_id = cs.id
             WHERE ca.student_id = :student_id
             AND cs.subject_id = :subject_id
             AND cs.section_id = :section_id"
        );

        $attendanceCheck->execute([
            ':student_id' => $enrollment['student_id'],
            ':subject_id' => $enrollment['subject_id'],
            ':section_id' => $enrollment['section_id']
        ]);

        if ((int) $attendanceCheck->fetchColumn() > 0) {
            return 'This enrollment cannot be changed because attendance records are linked to it.';
        }

        try {
            $sql = "UPDATE enrollments
                    SET student_id = :student_id,
                        subject_id = :subject_id,
                        section_id = :section_id
                    WHERE id = :id";

            $stmt = $this->db->prepare($sql);

            return $stmt->execute([
                ':student_id' => $studentId,
                ':subject_id' => $subjectId,
                ':section_id' => $sectionId,
                ':id' => $id
            ]);

        } catch (PDOException $e) {
            return 'Unable to update the enrollment. Please try again.';
        }
    }

    // Safely delete an enrollment
    public function deleteEnrollment(int $id): bool|string
    {
        $enrollment = $this->getEnrollmentById($id);

        if (!$enrollment) {
            return 'Enrollment not found.';
        }

        // Check attendance linked through the student's class schedule
        $attendanceCheck = $this->db->prepare(
            "SELECT COUNT(*)
             FROM class_attendance ca
             INNER JOIN class_schedules cs
                ON ca.schedule_id = cs.id
             WHERE ca.student_id = :student_id
             AND cs.subject_id = :subject_id
             AND cs.section_id = :section_id"
        );

        $attendanceCheck->execute([
            ':student_id' => $enrollment['student_id'],
            ':subject_id' => $enrollment['subject_id'],
            ':section_id' => $enrollment['section_id']
        ]);

        if ((int) $attendanceCheck->fetchColumn() > 0) {
            return 'This enrollment cannot be deleted because attendance records are linked to it.';
        }

        try {
            $stmt = $this->db->prepare(
                "DELETE FROM enrollments WHERE id = :id"
            );

            $stmt->execute([':id' => $id]);

            return $stmt->rowCount() > 0
                ? true
                : 'Enrollment not found.';

        } catch (PDOException $e) {
            return 'Unable to delete this enrollment because other records may be linked to it.';
        }
    }
}
