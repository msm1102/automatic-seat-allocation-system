<?php
session_start();
require_once __DIR__ . '/config/config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $role = $_POST['role'] ?? '';
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($role === 'student') {
        // Student login (using plain password)
        $stmt = $conn->prepare("SELECT * FROM students WHERE student_code = ? LIMIT 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $student = $stmt->get_result()->fetch_assoc();

        if ($student && $password === $student['password']) {
            $_SESSION['student_logged_in'] = true;
            $_SESSION['student_id'] = $student['student_code'];
            $_SESSION['student_name'] = $student['name'];
            header("Location: student_dashboard.php");
            exit;
        } else {
            $error = "Invalid student credentials.";
        }

    } elseif ($role === 'faculty') {
        // Faculty login (from DB instead of hardcoded)
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? AND role='faculty' LIMIT 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $faculty = $stmt->get_result()->fetch_assoc();

        if ($faculty && $password === $faculty['password']) {
            $_SESSION['faculty_logged_in'] = true;
            $_SESSION['faculty_id'] = $faculty['id'];
            $_SESSION['faculty_username'] = $faculty['username'];
            header("Location: faculty_dashboard.php");
            exit;
        } else {
            $error = "Invalid faculty credentials.";
        }

    } elseif ($role === 'admin') {
        // Admin login
        $stmt = $conn->prepare("SELECT * FROM users WHERE username=? AND role='admin' LIMIT 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $admin = $stmt->get_result()->fetch_assoc();

        if ($admin && $password === $admin['password']) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            header("Location: admin_dashboard.php");
            exit;
        } else {
            $error = "Invalid admin credentials.";
        }
    } else {
        $error = "Please select a role.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container-fluid bg-white shadow-sm mb-4">
  <div class="d-flex flex-column align-items-center p-3 text-center">
    <img src="assets/nub_logo_icon.png" alt="NUB Logo" class="mb-2 img-fluid" style="max-height: 200px;">
    <h3 class="m-0">Northern University Bangladesh - Exam Portal</h3>
  </div>
</div>

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-5">
      <div class="card shadow p-4">
        <h3 class="text-center mb-4">Login</h3>

        <?php if (!empty($error)): ?>
          <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="post">
          <div class="mb-3">
            <label for="role" class="form-label">Login As</label>
            <select name="role" id="role" class="form-select" required>
              <option value="">Select Role</option>
              <option value="student">Student</option>
              <option value="faculty">Faculty</option>
              <option value="admin">Admin</option>
            </select>
          </div>
          <div class="mb-3">
            <label for="username" class="form-label">Username / ID</label>
            <input type="text" name="username" id="username" class="form-control" required>
          </div>
          <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" id="password" class="form-control" required>
          </div>
          <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>
      </div>
    </div>
  </div>
</div>
</body>
</html>
