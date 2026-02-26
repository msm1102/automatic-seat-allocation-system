<?php
session_start();
require_once __DIR__ . '/config/config.php';

if (empty($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit;
}

// Add Exam Schedule
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_schedule'])) {
    $course_id = (int) $_POST['course_id'];
    $date = $_POST['exam_date'];
    $time = $_POST['exam_time'];

    if ($course_id && $date && $time) {
        $stmt = $conn->prepare("INSERT INTO exam_schedule (course_id, exam_date, exam_time) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $course_id, $date, $time);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: manage_exam_schedule.php");
    exit;
}

// Delete Exam Schedule
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM exam_schedule WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_exam_schedule.php");
    exit;
}

// Fetch All Courses
$courses = $conn->query("SELECT * FROM courses ORDER BY course_code");

// Fetch All Schedules
$schedules = $conn->query("
    SELECT es.id, c.course_code, c.course_name, es.exam_date, es.exam_time
    FROM exam_schedule es
    JOIN courses c ON es.course_id = c.id
    ORDER BY es.exam_date, es.exam_time
");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Manage Exam Schedule</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
  <div class="card shadow p-4">
    <h2>Manage Exam Schedule</h2>

    <!-- Add Schedule Form -->
    <form method="post" class="row g-3 mt-3">
      <div class="col-md-4">
        <select name="course_id" class="form-control" required>
          <option value="">Select Course</option>
          <?php while ($c = $courses->fetch_assoc()): ?>
            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['course_code'].' - '.$c['course_name']) ?></option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="col-md-3">
        <input type="date" name="exam_date" class="form-control" required>
      </div>
      <div class="col-md-3">
        <input type="time" name="exam_time" class="form-control" required>
      </div>
      <div class="col-md-2">
        <button type="submit" name="add_schedule" class="btn btn-primary w-100">Add</button>
      </div>
    </form>

    <!-- Schedule List -->
    <table class="table table-bordered table-striped mt-4">
      <thead class="table-dark">
        <tr>
          <th>ID</th>
          <th>Course Code</th>
          <th>Course Name</th>
          <th>Date</th>
          <th>Time</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
      <?php while ($row = $schedules->fetch_assoc()): ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= htmlspecialchars($row['course_code']) ?></td>
          <td><?= htmlspecialchars($row['course_name']) ?></td>
          <td><?= htmlspecialchars($row['exam_date']) ?></td>
          <td><?= htmlspecialchars($row['exam_time']) ?></td>
          <td>
            <a href="?delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this schedule?')">Delete</a>
          </td>
        </tr>
      <?php endwhile; ?>
      </tbody>
    </table>

    <a href="admin_dashboard.php" class="btn btn-secondary mt-3">Back to Dashboard</a>
  </div>
</div>
</body>
</html>
