
<?php

class ClassScheduleModel extends Model
{
    // Get all schedules or search
    public function getAllSchedules(string $search = ''): array
    {
        $sql = "SELECT
                    cs.id,
                    cs.subject_id,
                    cs.section_id,
                    cs.instructor_id,
                    cs.day_of_week,
                    cs.start_time,
                    cs.end_time,
                    s.subject_code,
                    s.subject_name,
                    sec.section_name,
                    u.full_name AS instructor_name
                FROM class_schedules cs
                INNER JOIN subjects s ON cs.subject_id = s.id
                INNER JOIN sections sec ON cs.section_id = sec.id
                INNER JOIN users u ON cs.instructor_id = u.id
                WHERE s.subject_code LIKE :code_search
                   OR s.subject_name LIKE :name_search
                   OR sec.section_name LIKE :section_search
                   OR u.full_name LIKE :instructor_search
                   OR cs.day_of_week LIKE :day_search
                ORDER BY
                    FIELD(
                        cs.day_of_week,
                        'Monday', 'Tuesday', 'Wednesday',
                        'Thursday', 'Friday', 'Saturday', 'Sunday'
                    ),
                    cs.start_time ASC";

        $keyword = '%' . $search . '%';
        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':code_search' => $keyword,
            ':name_search' => $keyword,
            ':section_search' => $keyword,
            ':instructor_search' => $keyword,
            ':day_search' => $keyword
        ]);

        return $stmt->fetchAll();
    }

    // Get one schedule by ID
    public function getScheduleById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM class_schedules WHERE id = :id LIMIT 1"
        );

        $stmt->execute([':id' => $id]);
        $schedule = $stmt->fetch();

        return $schedule ?: null;
    }

    // Get subjects
    public function getAllSubjects(): array
    {
        return $this->db->query(
            "SELECT id, subject_code, subject_name
             FROM subjects ORDER BY subject_code ASC"
        )->fetchAll();
    }

    // Get sections
    public function getAllSections(): array
    {
        return $this->db->query(
            "SELECT id, section_name
             FROM sections ORDER BY section_name ASC"
        )->fetchAll();
    }

    // Get active instructors
    public function getAllInstructors(): array
    {
        return $this->db->query(
            "SELECT id, full_name
             FROM users
             WHERE role = 'instructor'
             AND account_status = 'Active'
             ORDER BY full_name ASC"
        )->fetchAll();
    }

    // Validate schedule information
    private function validateSchedule(array $data): string|bool
    {
        $subjectId = (int) ($data['subject_id'] ?? 0);
        $sectionId = (int) ($data['section_id'] ?? 0);
        $instructorId = (int) ($data['instructor_id'] ?? 0);
        $day = trim($data['day_of_week'] ?? '');
        $startTime = trim($data['start_time'] ?? '');
        $endTime = trim($data['end_time'] ?? '');

        $validDays = [
            'Monday', 'Tuesday', 'Wednesday', 'Thursday',
            'Friday', 'Saturday', 'Sunday'
        ];

        if (
            $subjectId <= 0 || $sectionId <= 0 ||
            $instructorId <= 0 || $day === '' ||
            $startTime === '' || $endTime === ''
        ) {
            return 'Please complete all required fields.';
        }

        if (!in_array($day, $validDays, true)) {
            return 'Please select a valid day.';
        }

        if (
            !preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $startTime) ||
            !preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $endTime)
        ) {
            return 'Please enter valid start and end times.';
        }

        if ($startTime >= $endTime) {
            return 'The end time must be later than the start time.';
        }

        $checkSubject = $this->db->prepare(
            "SELECT id FROM subjects WHERE id = :id LIMIT 1"
        );
        $checkSubject->execute([':id' => $subjectId]);

        if (!$checkSubject->fetch()) {
            return 'The selected subject does not exist.';
        }

        $checkSection = $this->db->prepare(
            "SELECT id FROM sections WHERE id = :id LIMIT 1"
        );
        $checkSection->execute([':id' => $sectionId]);

        if (!$checkSection->fetch()) {
            return 'The selected section does not exist.';
        }

        $checkInstructor = $this->db->prepare(
            "SELECT id FROM users
             WHERE id = :id
             AND role = 'instructor'
             AND account_status = 'Active'
             LIMIT 1"
        );
        $checkInstructor->execute([':id' => $instructorId]);

        if (!$checkInstructor->fetch()) {
            return 'Please select an active instructor.';
        }

        return true;
    }

    // Check for overlapping schedules
    private function checkScheduleConflict(
        array $data,
        ?int $excludeId = null
    ): string|bool {
        $sql = "SELECT section_id, instructor_id
                FROM class_schedules
                WHERE day_of_week = :day
                AND start_time < :end_time
                AND end_time > :start_time";

        $params = [
            ':day' => trim($data['day_of_week']),
            ':end_time' => trim($data['end_time']),
            ':start_time' => trim($data['start_time'])
        ];

        if ($excludeId !== null) {
            $sql .= " AND id != :exclude_id";
            $params[':exclude_id'] = $excludeId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        foreach ($stmt->fetchAll() as $existing) {
            if ((int) $existing['section_id'] === (int) $data['section_id']) {
                return 'This section already has a class scheduled during that time.';
            }

            if ((int) $existing['instructor_id'] === (int) $data['instructor_id']) {
                return 'This instructor already has a class scheduled during that time.';
            }
        }

        return true;
    }

    // Create a schedule
    public function createSchedule(array $data): bool|string
    {
        $validation = $this->validateSchedule($data);

        if ($validation !== true) {
            return $validation;
        }

        $conflict = $this->checkScheduleConflict($data);

        if ($conflict !== true) {
            return $conflict;
        }

        try {
            $sql = "INSERT INTO class_schedules
                    (subject_id, section_id, instructor_id,
                     day_of_week, start_time, end_time)
                    VALUES
                    (:subject_id, :section_id, :instructor_id,
                     :day_of_week, :start_time, :end_time)";

            $stmt = $this->db->prepare($sql);

            return $stmt->execute([
                ':subject_id' => (int) $data['subject_id'],
                ':section_id' => (int) $data['section_id'],
                ':instructor_id' => (int) $data['instructor_id'],
                ':day_of_week' => trim($data['day_of_week']),
                ':start_time' => trim($data['start_time']),
                ':end_time' => trim($data['end_time'])
            ]);
        } catch (PDOException $e) {
            return 'Unable to create the class schedule. Please try again.';
        }
    }

    // Update a schedule
    public function updateSchedule(int $id, array $data): bool|string
    {
        $validation = $this->validateSchedule($data);

        if ($validation !== true) {
            return $validation;
        }

        $conflict = $this->checkScheduleConflict($data, $id);

        if ($conflict !== true) {
            return $conflict;
        }

        try {
            $sql = "UPDATE class_schedules
                    SET subject_id = :subject_id,
                        section_id = :section_id,
                        instructor_id = :instructor_id,
                        day_of_week = :day_of_week,
                        start_time = :start_time,
                        end_time = :end_time
                    WHERE id = :id";

            $stmt = $this->db->prepare($sql);

            return $stmt->execute([
                ':subject_id' => (int) $data['subject_id'],
                ':section_id' => (int) $data['section_id'],
                ':instructor_id' => (int) $data['instructor_id'],
                ':day_of_week' => trim($data['day_of_week']),
                ':start_time' => trim($data['start_time']),
                ':end_time' => trim($data['end_time']),
                ':id' => $id
            ]);
        } catch (PDOException $e) {
            return 'Unable to update the class schedule. Please try again.';
        }
    }

    // Delete a schedule only if it has no attendance records
    public function deleteSchedule(int $id): bool|string
    {
        $schedule = $this->getScheduleById($id);

        if (!$schedule) {
            return 'Class schedule not found.';
        }

        $checkAttendance = $this->db->prepare(
            "SELECT COUNT(*)
             FROM class_attendance
             WHERE schedule_id = :schedule_id"
        );

        $checkAttendance->execute([
            ':schedule_id' => $id
        ]);

        if ((int) $checkAttendance->fetchColumn() > 0) {
            return 'This schedule cannot be deleted because it has attendance records.';
        }

        try {
            $stmt = $this->db->prepare(
                "DELETE FROM class_schedules WHERE id = :id"
            );

            return $stmt->execute([':id' => $id]);
        } catch (PDOException $e) {
            return 'Unable to delete this schedule. It may be linked to other records.';
        }
    }
}
