<?php
session_start();
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

// Check login
if (empty($_SESSION['student_id'])) {
    header("Location: index.php");
    exit;
}

$student_id = $_SESSION['student_id'];
$student = get_student_by_student_id($conn, $student_id);
if (!$student) { 
    die('Student not found.'); 
}

// Student info
$isPaid      = is_paid($student);
$allowAdmit  = is_admit_allowed($conn, $student);
$scheduleRes = get_schedule_for_student($conn, $student_id);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    @media print {
      body * { visibility: hidden; }
      #admitCard, #admitCard * { visibility: visible; }
      #admitCard { position: absolute; left: 0; top: 0; width: 100%; }
    }
  </style>
</head>
<body class="bg-light">

<?php include __DIR__ . '/includes/header.php'; ?>

<div class="container mt-5">

  <!-- Admit Card Section -->
  <div class="card shadow p-4 mb-4" id="admitCard">
    <h2>Admit Card</h2>
    <hr>
    <h4>Student Info</h4>
    <p><strong>Name:</strong> <?= htmlspecialchars($student['name'] ?? 'Unknown'); ?></p>
    <p><strong>ID:</strong> <?= htmlspecialchars($student_id); ?></p>
    <p><strong>Department:</strong> <?= htmlspecialchars($student['department'] ?? 'N/A'); ?></p>
    <p><strong>Batch:</strong> <?= htmlspecialchars($student['Batch'] ?? ($student['batch'] ?? 'N/A')); ?></p>
    <p><strong>Payment Status:</strong> 
      <span class="<?= $isPaid ? 'text-success' : 'text-danger'; ?>">
        <?= htmlspecialchars(strtoupper($student['Payment_status'] ?? ($student['payment_status'] ?? 'N/A'))); ?>
      </span>
    </p>

    <h4 class="mt-4">Exam Schedule and Seat Allocation</h4>
    <?php if ($scheduleRes && $scheduleRes->num_rows > 0): ?>
      <table class="table table-striped table-bordered mt-3">
        <thead class="table-dark">
        <tr>
          <th>Course Code</th>
          <th>Course Name</th>
          <th>Date</th>
          <th>Time</th>
          <th>Room No</th>
          <th>Seat No</th>
        </tr>
        </thead>
        <tbody>
        <?php while ($row = $scheduleRes->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars($row['course_code']); ?></td>
            <td><?= htmlspecialchars($row['course_name']); ?></td>
            <td><?= htmlspecialchars($row['exam_date']); ?></td>
            <td><?= htmlspecialchars($row['exam_time']); ?></td>
            <td><?= htmlspecialchars($row['room_no']); ?></td>
            <td><?= htmlspecialchars($row['seat_no']); ?></td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    <?php else: ?>
      <p class="text-muted mt-3">No exam schedule found.</p>
    <?php endif; ?>
  </div>

  <!-- Buttons -->
  <div class="d-flex gap-2">
    <?php if ($allowAdmit): ?>
      <a href="generate-admit-card.php" class="btn btn-success">Download PDF</a>
      <button onclick="window.print();" class="btn btn-primary">Print Admit Card</button>
    <?php else: ?>
      <div class="alert alert-warning">
        Admit card unavailable. Please clear your payment or request faculty approval.
      </div>
      <?php if (approvals_table_exists($conn)): ?>
        <a href="request_approval.php" class="btn btn-warning">Request Approval from Faculty</a>
      <?php endif; ?>
    <?php endif; ?>
  </div>

  <!-- ✅ Correct logout button -->
  <a href="logout.php" class="btn btn-outline-secondary mt-4">Logout</a>

</div>
</body>
</html>
