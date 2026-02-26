<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

csrf_check();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$user_id  = trim($_POST['user_id'] ?? '');
$password = $_POST['password'] ?? '';

if ($user_id === '' || $password === '') {
    $_SESSION['error_message'] = 'Please enter your Student ID and Password.';
    header('Location: index.php');
    exit;
}

$student = get_student_by_student_id($conn, $user_id);
if (!$student) {
    $_SESSION['error_message'] = 'Invalid Student ID or Password.';
    header('Location: index.php');
    exit;
}

$ok = false;

// 1) Try hashed password first
if (!empty($student['password_hash'])) {
    if (password_verify($password, $student['password_hash'])) {
        $ok = true;
    }
}

// 2) Fallback to initial_password (first login)
if (!$ok && !empty($student['initial_password'])) {
    if (hash_equals($student['initial_password'], $password)) {
        $ok = true;

        // Upgrade to hash and clear initial_password
        $newHash = password_hash($password, PASSWORD_BCRYPT);
        $upd = $conn->prepare("UPDATE students SET password_hash=?, initial_password=NULL WHERE student_code=?");
        $upd->bind_param("ss", $newHash, $user_id);
        $upd->execute();
    }
}

if (!$ok) {
    $_SESSION['error_message'] = 'Invalid Student ID or Password.';
    header('Location: index.php');
    exit;
}

// Successful login
session_regenerate_id(true);
$_SESSION['student_id']   = $student['student_code'] ?? $user_id;
$_SESSION['student_name'] = $student['name'] ?? 'Student';
$_SESSION['student_pk']   = (int)($student['id'] ?? 0);

header('Location: student_dashboard.php');
exit;

<?php
session_start();
require_once __DIR__ . '/config/config.php';

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';
$role     = $_POST['role'] ?? '';

// Student login
if ($role === 'student') {
    $stmt = $conn->prepare("SELECT * FROM students WHERE student_code = ? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $res = $stmt->get_result();
    $student = $res->fetch_assoc();

    if ($student && $password === $student['password']) { // adjust if hashed
        $_SESSION['student_id'] = $student['student_code'];
        header("Location: student_dashboard.php");
        exit;
    } else {
        die("Invalid student login.");
    }
}

// Faculty login
if ($role === 'faculty') {
    if ($username === 'faculty' && $password === 'faculty123') {
        $_SESSION['faculty_logged_in'] = true;
        header("Location: faculty_dashboard.php");
        exit;
    } else {
        die("Invalid faculty login.");
    }
}

// Admin login
if ($role === 'admin') {
    if ($username === 'admin' && $password === 'admin123') {
        $_SESSION['admin_logged_in'] = true;
        header("Location: admin_dashboard.php");
        exit;
    } else {
        die("Invalid admin login.");
    }
}

die("Invalid role or credentials.");
