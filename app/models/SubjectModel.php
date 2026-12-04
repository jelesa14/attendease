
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
}
