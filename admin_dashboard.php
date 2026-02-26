<?php


session_start();
if (empty($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit;
}
?>
<?php include __DIR__ . '/includes/header.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
  <div class="card shadow p-4">
    <h2>Admin Dashboard</h2>
    <ul class="list-group">
      <li class="list-group-item"><a href="manage_courses.php">Manage Courses</a></li>
      <li class="list-group-item"><a href="manage_schedule.php">Manage Exam Schedule</a></li>
      <li class="list-group-item"><a href="manage_rooms.php">Manage Rooms</a></li>
      <li class="list-group-item"><a href="allocate_seats.php">Allocate Seats</a></li>
    </ul>
    <a href="admin_logout.php" class="btn btn-outline-secondary mt-3">Logout</a>
  </div>
  <a href="logout.php" class="btn btn-danger">Logout</a>
</div>
</body>
</html>
