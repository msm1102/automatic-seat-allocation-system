<?php
require_once __DIR__ . '/config/config.php';
if (empty($_SESSION['admin_logged_in'])) { header("Location: admin_login.php"); exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_check(); }

$errors = [];

/* Fetch courses for dropdown */
$courses = $conn->query("SELECT id, course_code, course_name FROM courses ORDER BY course_code");

/* Create schedule */
if (isset($_POST['action']) && $_POST['action'] === 'create') {
    $course_id = (int)($_POST['course_id'] ?? 0);
    $exam_date = $_POST['exam_date'] ?? '';
    $exam_time = $_POST['exam_time'] ?? '';
    if (!$course_id || !$exam_date || !$exam_time) {
        $errors[] = "Please select course, date and time.";
    } else {
        $stmt = $conn->prepare("INSERT INTO exam_schedule (course_id, exam_date, exam_time) VALUES (?, ?, ?)");
        $stmt->bind_param('iss', $course_id, $exam_date, $exam_time);
        if (!$stmt->execute()) $errors[] = "DB error: " . $stmt->error;
        $stmt->close();
        if (empty($errors)) { header("Location: manage_schedule.php"); exit; }
    }
}

/* Delete */
if (isset($_POST['action']) && $_POST['action'] === 'delete' && isset($_POST['id'])) {
    $id = (int)$_POST['id'];
    $stmt = $conn->prepare("DELETE FROM exam_schedule WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_schedule.php");
    exit;
}

/* Fetch schedules with course info */
$schedules = $conn->query("
  SELECT es.id, es.exam_date, es.exam_time, c.course_code, c.course_name, c.id AS course_id
  FROM exam_schedule es
  JOIN courses c ON c.id = es.course_id
  ORDER BY es.exam_date, es.exam_time
");
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Manage Exam Schedule</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
<div class="container">
  <h3>Manage Exam Schedule</h3>

  <?php if ($errors): ?><div class="alert alert-danger"><?= implode('<br>', $errors) ?></div><?php endif; ?>

  <form method="post" class="row g-2 mb-4">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
    <input type="hidden" name="action" value="create">
    <div class="col-md-4">
      <select name="course_id" class="form-select" required>
        <option value="">Select course</option>
        <?php while ($c = $courses->fetch_assoc()): ?>
          <option value="<?= (int)$c['id'] ?>"><?= htmlspecialchars($c['course_code'].' — '.$c['course_name']) ?></option>
        <?php endwhile; ?>
      </select>
    </div>
    <div class="col-md-3"><input type="date" name="exam_date" class="form-control" required></div>
    <div class="col-md-3"><input type="time" name="exam_time" class="form-control" required></div>
    <div class="col-md-2"><button class="btn btn-primary w-100">Add Schedule</button></div>
  </form>

  <table class="table table-bordered bg-white">
    <thead><tr><th>Course</th><th>Date</th><th>Time</th><th>Action</th></tr></thead>
    <tbody>
    <?php while ($s = $schedules->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($s['course_code'].' — '.$s['course_name']) ?></td>
        <td><?= htmlspecialchars($s['exam_date']) ?></td>
        <td><?= htmlspecialchars($s['exam_time']) ?></td>
        <td>
          <form method="post" onsubmit="return confirm('Delete this schedule?');" class="d-inline">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
            <button class="btn btn-sm btn-outline-danger">Delete</button>
          </form>
          <a href="allocate_seats.php?schedule_id=<?= (int)$s['id'] ?>" class="btn btn-sm btn-outline-primary">Allocate Seats</a>
        </td>
      </tr>
    <?php endwhile; ?>
    </tbody>
  </table>

  <a href="admin_dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
</div>
</body>
</html>
