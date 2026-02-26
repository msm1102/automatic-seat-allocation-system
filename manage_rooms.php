<?php
session_start();
require_once __DIR__ . '/config/config.php';

if (empty($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit;
}

// Add Room
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_room'])) {
    $room_no = trim($_POST['room_no']);
    $capacity = (int) $_POST['capacity'];

    if ($room_no && $capacity > 0) {
        $stmt = $conn->prepare("INSERT INTO rooms (room_no, capacity) VALUES (?, ?)");
        $stmt->bind_param("si", $room_no, $capacity);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: manage_rooms.php");
    exit;
}

// Delete Room
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM rooms WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_rooms.php");
    exit;
}

// Fetch All Rooms
$rooms = $conn->query("SELECT * FROM rooms ORDER BY room_no ASC");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Manage Rooms</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
  <div class="card shadow p-4">
    <h2>Manage Rooms</h2>

    <!-- Add Room Form -->
    <form method="post" class="row g-3 mt-3">
      <div class="col-md-5">
        <input type="text" name="room_no" placeholder="Room No (e.g., A-101)" class="form-control" required>
      </div>
      <div class="col-md-5">
        <input type="number" name="capacity" placeholder="Capacity" class="form-control" required>
      </div>
      <div class="col-md-2">
        <button type="submit" name="add_room" class="btn btn-primary w-100">Add</button>
      </div>
    </form>

    <!-- Room List -->
    <table class="table table-bordered table-striped mt-4">
      <thead class="table-dark">
        <tr>
          <th>ID</th>
          <th>Room No</th>
          <th>Capacity</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
      <?php while ($row = $rooms->fetch_assoc()): ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= htmlspecialchars($row['room_no']) ?></td>
          <td><?= htmlspecialchars($row['capacity']) ?></td>
          <td>
            <a href="?delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this room?')">Delete</a>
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
