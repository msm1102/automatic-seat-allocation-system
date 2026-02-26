<?php
require_once __DIR__ . '/config/config.php';
if (empty($_SESSION['admin_logged_in'])) { header("Location: admin_login.php"); exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_check(); }

$msg = '';
$errors = [];

/* Load schedules for dropdown */
$dd = $conn->query("
  SELECT es.id, es.exam_date, es.exam_time, c.id AS course_id, c.course_code, c.course_name
  FROM exam_schedule es
  JOIN courses c ON c.id = es.course_id
  ORDER BY es.exam_date DESC, es.exam_time DESC
");

if (isset($_POST['action']) && $_POST['action'] === 'allocate') {
    $schedule_id = (int)($_POST['schedule_id'] ?? 0);
    if (!$schedule_id) $errors[] = "Select a schedule.";
    else {
        // get course_id for schedule
        $stmt = $conn->prepare("SELECT course_id FROM exam_schedule WHERE id = ?");
        $stmt->bind_param('i', $schedule_id); $stmt->execute(); $stmt->bind_result($course_id); $stmt->fetch(); $stmt->close();

        if (!$course_id) $errors[] = "Schedule not found.";
        else {
            // fetch students enrolled in this course
            $students = [];
            $stmt = $conn->prepare("
                SELECT s.student_id, s.student_code, s.name
                FROM enrollments e
                JOIN students s ON s.student_id = e.student_id
                WHERE e.course_id = ?
                ORDER BY s.student_code ASC
            ");
            $stmt->bind_param('i', $course_id); $stmt->execute(); $res = $stmt->get_result();
            while ($r = $res->fetch_assoc()) $students[] = $r;
            $stmt->close();

            // fetch rooms
            $rooms = [];
            $rres = $conn->query("SELECT room_no, capacity FROM rooms ORDER BY capacity DESC, room_no ASC");
            while ($r = $rres->fetch_assoc()) $rooms[] = $r;

            $total_cap = array_sum(array_column($rooms, 'capacity'));
            if (count($students) === 0) {
                $errors[] = "No students enrolled for this course.";
            } elseif ($total_cap < count($students)) {
                $errors[] = "Not enough total room capacity. Capacity {$total_cap}, students " . count($students);
            } else {
                // start transaction
                $conn->begin_transaction();
                try {
                    // remove existing allocations for this course
                    $stmt = $conn->prepare("DELETE FROM seat_allocations WHERE course_id = ?");
                    $stmt->bind_param('i', $course_id);
                    $stmt->execute(); $stmt->close();

                    // allocate: fill rooms in order
                    $idx = 0; // index in $students
                    foreach ($rooms as $room) {
                        $cap = (int)$room['capacity'];
                        for ($seat = 1; $seat <= $cap && $idx < count($students); $seat++) {
                            $stu = $students[$idx++];
                            $room_no = $room['room_no'];
                            $seat_no = 'S' . $seat; // e.g., S1, S2, ...
                            $stmt = $conn->prepare("INSERT INTO seat_allocations (student_id, course_id, room_no, seat_no) VALUES (?, ?, ?, ?)");
                            $stmt->bind_param('iiss', $stu['student_id'], $course_id, $room_no, $seat_no);
                            if (!$stmt->execute()) throw new Exception("Insert failed: " . $stmt->error);
                            $stmt->close();
                        }
                        if ($idx >= count($students)) break;
                    }
                    $conn->commit();
                    $msg = "Seat allocation completed for " . count($students) . " students.";
                } catch (Exception $e) {
                    $conn->rollback();
                    $errors[] = "Allocation failed: " . $e->getMessage();
                }
            }
        }
    }
}

/* View allocations for a schedule (via GET schedule_id) */
$view_allocations = null;
$selected_schedule = (int)($_GET['schedule_id'] ?? 0);
if ($selected_schedule) {
    // find course_id for schedule
    $stmt = $conn->prepare("SELECT course_id FROM exam_schedule WHERE id = ?");
    $stmt->bind_param('i', $selected_schedule); $stmt->execute(); $stmt->bind_result($view_course_id); $stmt->fetch(); $stmt->close();
    if ($view_course_id) {
        $stmt = $conn->prepare("
            SELECT sa.room_no, sa.seat_no, s.student_code, s.name
            FROM seat_allocations sa
            JOIN students s ON s.student_id = sa.student_id
            WHERE sa.course_id = ?
            ORDER BY sa.room_no, sa.seat_no
        ");
        $stmt->bind_param('i', $view_course_id); $stmt->execute(); $view_allocations = $stmt->get_result();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Allocate Seats</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
<div class="container">
  <h3>Allocate Seats</h3>

  <?php if ($msg): ?><div class="alert alert-success"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
  <?php if ($errors): ?><div class="alert alert-danger"><?= implode('<br>', $errors) ?></div><?php endif; ?>

  <form method="post" class="row g-2 mb-3">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
    <input type="hidden" name="action" value="allocate">
    <div class="col-md-8">
      <select name="schedule_id" class="form-select" required>
        <option value="">Select Schedule</option>
        <?php while ($d = $dd->fetch_assoc()): ?>
          <option value="<?= (int)$d['id'] ?>"><?= htmlspecialchars("{$d['course_code']} — {$d['course_name']} | {$d['exam_date']} {$d['exam_time']}") ?></option>
        <?php endwhile; ?>
      </select>
    </div>
    <div class="col-md-4">
      <button class="btn btn-primary w-100">Auto Allocate Seats</button>
    </div>
  </form>

  <form method="get" class="row g-2 mb-3">
    <div class="col-md-8">
      <input type="number" class="form-control" name="schedule_id" placeholder="Enter schedule ID to view allocations" value="<?= $selected_schedule ?: '' ?>">
    </div>
    <div class="col-md-4"><button class="btn btn-outline-secondary w-100">View Allocations</button></div>
  </form>

  <?php if ($view_allocations && $view_allocations->num_rows): ?>
    <div class="card p-3">
      <h5>Current Allocations</h5>
      <table class="table table-sm table-striped">
        <thead><tr><th>Room</th><th>Seat</th><th>Student ID</th><th>Name</th></tr></thead>
        <tbody>
          <?php while ($a = $view_allocations->fetch_assoc()): ?>
            <tr>
              <td><?= htmlspecialchars($a['room_no']) ?></td>
              <td><?= htmlspecialchars($a['seat_no']) ?></td>
              <td><?= htmlspecialchars($a['student_code']) ?></td>
              <td><?= htmlspecialchars($a['name']) ?></td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  <?php elseif ($selected_schedule): ?>
    <div class="alert alert-warning">No allocations found for this schedule/course.</div>
  <?php endif; ?>

  <a href="admin_dashboard.php" class="btn btn-secondary mt-3">Back to Dashboard</a>
</div>
</body>
</html>

