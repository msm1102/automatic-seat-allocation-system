<?php
session_start();
require_once __DIR__ . '/config/config.php';

if (empty($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit;
}

// Add Course
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_course'])) {
    $code = trim($_POST['course_code']);
    $name = trim($_POST['course_name']);

    if ($code && $name) {
        $stmt = $conn->prepare("INSERT INTO courses (course_code, course_name) VALUES (?, ?)");
        $stmt->bind_param("ss", $code, $name);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: manage_courses.php");
    exit;
}

// Delete Course
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM courses WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_courses.php");
    exit;
}

// Fetch All Courses
$result = $conn->query("SELECT * FROM courses ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Manage Courses</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
  <div class="card shadow p-4">
    <h2>Manage Courses</h2>

    <!-- Add Course Form -->
    <form method="post" class="row g-3 mt-3">
      <div class="col-md-4">
        <input type="text" name="course_code" class="form-control" placeholder="Course Code" required>
      </div>
      <div class="col-md-6">
        <input type="text" name="course_name" class="form-control" placeholder="Course Name" required>
      </div>
      <div class="col-md-2">
        <button type="submit" name="add_course" class="btn btn-primary w-100">Add</button>
      </div>
    </form>

    <!-- Course List -->
    <table class="table table-bordered table-striped mt-4">
      <thead class="table-dark">
        <tr>
          <th>ID</th>
          <th>Course Code</th>
          <th>Course Name</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
      <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= htmlspecialchars($row['course_code']) ?></td>
          <td><?= htmlspecialchars($row['course_name']) ?></td>
          <td>
            <a href="?delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this course?')">Delete</a>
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
