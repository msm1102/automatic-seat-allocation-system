<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Fetch student row by student_code (the login ID the student types in).
 */
function get_student_by_student_id(mysqli $conn, string $student_code): ?array {
    $stmt = $conn->prepare("SELECT * FROM students WHERE student_code = ? LIMIT 1");
    $stmt->bind_param("s", $student_code);
    $stmt->execute();
    $res = $stmt->get_result();
    return $res->fetch_assoc() ?: null;
}

/**
 * Convert student_code (like 41230301945) -> numeric student_id (PK from students table).
 */
function get_student_pk_from_code(mysqli $conn, string $student_code): ?int {
    $stmt = $conn->prepare("SELECT student_id FROM students WHERE student_code = ? LIMIT 1");
    $stmt->bind_param("s", $student_code);
    $stmt->execute();
    $stmt->bind_result($pk);
    if ($stmt->fetch()) {
        $stmt->close();
        return (int)$pk;
    }
    $stmt->close();
    return null;
}

/**
 * Check if a student has paid.
 * Works if payment_status column stores '1', 'paid', or 'yes'.
 */
function is_paid(array $student): bool {
    $status = $student['payment_status'] ?? ($student['Payment_status'] ?? null);
    if (is_null($status)) return false;
    $s = strtolower((string)$status);
    return ($s === '1' || $s === 'paid' || $s === 'yes');
}

/**
 * Check if approvals table exists (for faculty approval feature).
 */
function approvals_table_exists(mysqli $conn): bool {
    $res = $conn->query("SHOW TABLES LIKE 'approvals'");
    return $res && $res->num_rows > 0;
}

/**
 * Decide if admit card is allowed:
 *  - Always allowed if paid
 *  - Or allowed if faculty approval exists (approved = 1)
 */
function is_admit_allowed(mysqli $conn, array $student): bool {
    if (is_paid($student)) return true;

    if (approvals_table_exists($conn)) {
        $studentId = $student['student_id'] ?? null;

        if ($studentId) {
            $stmt = $conn->prepare("SELECT COUNT(*) FROM approvals WHERE student_id = ? AND status = 'approved'");
            $stmt->bind_param("i", $studentId);
        } else {
            $stmt = $conn->prepare("SELECT COUNT(*) FROM approvals WHERE student_code = ? AND status = 'approved'");
            $stmt->bind_param("s", $student['student_code']);
        }

        $stmt->execute();
        $stmt->bind_result($cnt);
        $stmt->fetch();
        $stmt->close();
        return $cnt > 0;
    }
    return false;
}


/**
 * Fetch schedule + seat allocation for a student.
 * Input: student_code (string)
 * Internally converts to student_id INT and queries enrollments/courses/exam_schedule/seat_allocations.
 */
function get_schedule_for_student(mysqli $conn, string $student_code): ?mysqli_result {
    $studentId = get_student_pk_from_code($conn, $student_code);
    if (!$studentId) return null;

    $sql = "
        SELECT 
            c.course_code,
            c.course_name,
            es.exam_date,
            es.exam_time,
            sa.room_no,
            sa.seat_no
        FROM enrollments e
        JOIN courses c              ON e.course_id = c.id
        LEFT JOIN exam_schedule es  ON es.course_id = c.id
        LEFT JOIN seat_allocations sa 
               ON sa.student_id = e.student_id AND sa.course_id = c.id
        WHERE e.student_id = ?
        ORDER BY es.exam_date, es.exam_time, c.course_code
    ";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $studentId);
    $stmt->execute();
    return $stmt->get_result();
}

/**
 * Require login, else redirect to login page.
 */
function require_login(): void {
    if (empty($_SESSION['student_id'])) {
        header("Location: index.php");
        exit;
    }
}

/**
 * Debug helper — dump variable and stop execution.
 */
function dd($var): void {
    echo "<pre>";
    var_dump($var);
    echo "</pre>";
    exit;
}

function allocate_seats_for_course(mysqli $conn, int $courseId): void {
    // Get all students enrolled in this course who are paid/approved
    $sql = "
        SELECT s.student_id
        FROM enrollments e
        JOIN students s ON e.student_id = s.student_id
        WHERE e.course_id = ? 
        AND (
            s.payment_status = 'paid' 
            OR EXISTS (
                SELECT 1 FROM approvals a 
                WHERE a.student_id = s.student_id AND a.status = 'approved'
            )
        )
    ";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $courseId);
    $stmt->execute();
    $res = $stmt->get_result();

    $students = [];
    while ($row = $res->fetch_assoc()) {
        $students[] = $row['student_id'];
    }

    if (empty($students)) return;

    // Get rooms with capacity
    $rooms = [];
    $roomRes = $conn->query("SELECT room_no, capacity FROM rooms ORDER BY room_no ASC");
    while ($r = $roomRes->fetch_assoc()) {
        $rooms[] = $r;
    }

    // Assign seats
    $roomIndex = 0;
    $seatNo = 1;
    foreach ($students as $sid) {
        $room = $rooms[$roomIndex];
        $room_no = $room['room_no'];

        // Insert seat allocation
        $stmt2 = $conn->prepare("
            INSERT INTO seat_allocations (student_id, course_id, room_no, seat_no)
            VALUES (?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE room_no = VALUES(room_no), seat_no = VALUES(seat_no)
        ");
        $stmt2->bind_param("iisi", $sid, $courseId, $room_no, $seatNo);
        $stmt2->execute();

        $seatNo++;
        if ($seatNo > $room['capacity']) {
            $roomIndex++;
            $seatNo = 1;
            if ($roomIndex >= count($rooms)) {
                // No more rooms available
                break;
            }
        }
    }
}

