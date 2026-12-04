
<?php

class SubjectModel extends Model
{
    // Get all subjects or search by code/name
    public function getAllSubjects(string $search = ''): array
    {
        $sql = "SELECT id, subject_code, subject_name
                FROM subjects
                WHERE subject_code LIKE :search
                   OR subject_name LIKE :search
                ORDER BY subject_code ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':search' => '%' . $search . '%'
        ]);

        return $stmt->fetchAll();
    }

    // Get one subject by ID
    public function getSubjectById(int $id): ?array
    {
        $sql = "SELECT id, subject_code, subject_name
                FROM subjects
                WHERE id = :id
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);

        $subject = $stmt->fetch();

        return $subject ?: null;
    }

    // Create a new subject
    public function createSubject(array $data): bool|string
    {
        $subjectCode = strtoupper(trim($data['subject_code'] ?? ''));
        $subjectName = trim($data['subject_name'] ?? '');

        if ($subjectCode === '' || $subjectName === '') {
            return 'Please complete all required fields.';
        }

        $check = $this->db->prepare(
            "SELECT id FROM subjects
             WHERE subject_code = :subject_code
             LIMIT 1"
        );

        $check->execute([
            ':subject_code' => $subjectCode
        ]);

        if ($check->fetch()) {
            return 'This subject code is already registered.';
        }

        try {
            $sql = "INSERT INTO subjects (subject_code, subject_name)
                    VALUES (:subject_code, :subject_name)";

            $stmt = $this->db->prepare($sql);

            return $stmt->execute([
                ':subject_code' => $subjectCode,
                ':subject_name' => $subjectName
            ]);

        } catch (PDOException $e) {
            return 'Unable to register the subject. Please try again.';
        }
    }

    // Update an existing subject
    public function updateSubject(int $id, array $data): bool|string
    {
        $subjectCode = strtoupper(trim($data['subject_code'] ?? ''));
        $subjectName = trim($data['subject_name'] ?? '');

        if ($subjectCode === '' || $subjectName === '') {
            return 'Please complete all required fields.';
        }

        $check = $this->db->prepare(
            "SELECT id FROM subjects
             WHERE subject_code = :subject_code
             AND id != :id
             LIMIT 1"
        );

        $check->execute([
            ':subject_code' => $subjectCode,
            ':id' => $id
        ]);

        if ($check->fetch()) {
            return 'This subject code is already registered.';
        }

        try {
            $sql = "UPDATE subjects
                    SET subject_code = :subject_code,
                        subject_name = :subject_name
                    WHERE id = :id";

            $stmt = $this->db->prepare($sql);

            return $stmt->execute([
                ':subject_code' => $subjectCode,
                ':subject_name' => $subjectName,
                ':id' => $id
            ]);

        } catch (PDOException $e) {
            return 'Unable to update the subject. Please try again.';
        }
    }

    // Safely delete a subject
    public function deleteSubject(int $id): bool|string
    {
        $subject = $this->getSubjectById($id);

        if (!$subject) {
            return 'Subject not found.';
        }

        // Check student enrollments
        $checkEnrollments = $this->db->prepare(
            "SELECT COUNT(*)
             FROM enrollments
             WHERE subject_id = :subject_id"
        );

        $checkEnrollments->execute([
            ':subject_id' => $id
        ]);

        // Check class schedules
        $checkSchedules = $this->db->prepare(
            "SELECT COUNT(*)
             FROM class_schedules
             WHERE subject_id = :subject_id"
        );

        $checkSchedules->execute([
            ':subject_id' => $id
        ]);

        if (
            (int)$checkEnrollments->fetchColumn() > 0 ||
            (int)$checkSchedules->fetchColumn() > 0
        ) {
            return 'This subject cannot be deleted because student enrollments or class schedules are linked to it. Remove or reassign those records first.';
        }

        try {
            $stmt = $this->db->prepare(
                "DELETE FROM subjects WHERE id = :id"
            );

            $stmt->execute([':id' => $id]);

            return $stmt->rowCount() > 0
                ? true
                : 'Subject not found.';

        } catch (PDOException $e) {
            return 'Unable to delete this subject because other records may be linked to it.';
        }
    }
}
