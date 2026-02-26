<?php
session_start();
require_once __DIR__ . '/config/config.php';

if (empty($_SESSION['faculty_logged_in'])) {
    header("Location: index.php");
    exit;
}

$facultyId = 1; // TODO: replace with real logged-in faculty id later

/* Approve student */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['approve_id'])) {
    $studentId = (int) $_POST['approve_id'];

    $stmt = $conn->prepare("
        INSERT INTO approvals (student_id, status, faculty_id, created_at)
        VALUES (?, 'approved', ?, NOW())
        ON DUPLICATE KEY UPDATE 
            status='approved', 
            faculty_id=VALUES(faculty_id), 
            created_at=NOW()
    ");
    $stmt->bind_param("ii", $studentId, $facultyId);
    $stmt->execute();
    $stmt->close();
}

/* Unapprove student */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['unapprove_id'])) {
    $studentId = (int) $_POST['unapprove_id'];

    $stmt = $conn->prepare("
        UPDATE approvals 
        SET status='unapproved', faculty_id=?, created_at=NOW()
        WHERE student_id=?
    ");
    $stmt->bind_param("ii", $facultyId, $studentId);
    $stmt->execute();
    $stmt->close();
}

/* Fetch unpaid students (due > 0 and not approved) */
$unpaidSql = "
    SELECT v.*, s.student_id, a.status
    FROM v_student_term_balance v
    JOIN students s ON v.student_code = s.student_code
    LEFT JOIN approvals a ON s.student_id = a.student_id
    WHERE v.due > 0 AND (a.status IS NULL OR a.status != 'approved')
    ORDER BY s.student_id DESC
";
$unpaidRes = $conn->query($unpaidSql);

/* Fetch approved students */
$approvedSql = "
    SELECT v.*, s.student_id, a.created_at
    FROM v_student_term_balance v
    JOIN students s ON v.student_code = s.student_code
    JOIN approvals a ON s.student_id = a.student_id
    WHERE a.status = 'approved'
    ORDER BY a.created_at DESC
";
$approvedRes = $conn->query($approvedSql);
?>
<?php include __DIR__ . '/includes/header.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Faculty Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
  <h2 class="mb-4">Faculty Dashboard</h2>

  <!-- Unpaid Students -->
  <div class="card mb-4 shadow p-3">
    <h4>Unpaid Students (Require Approval)</h4>
    <?php if ($unpaidRes && $unpaidRes->num_rows > 0): ?>
      <table class="table table-bordered mt-3">
        <thead class="table-dark">
          <tr>
            <th>Student Code</th>
            <th>Name</th>
            <th>Department</th>
            <th>Batch</th>
            <th>Term</th>
            <th>Total Fee</th>
            <th>Paid</th>
            <th>Due</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
        <?php while ($row = $unpaidRes->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars($row['student_code']); ?></td>
            <td><?= htmlspecialchars($row['name']); ?></td>
            <td><?= htmlspecialchars($row['department']); ?></td>
            <td><?= htmlspecialchars($row['batch']); ?></td>
            <td><?= htmlspecialchars($row['term']); ?></td>
            <td><?= number_format((float)$row['total_fee'], 2); ?></td>
            <td><?= number_format((float)$row['paid'], 2); ?></td>
            <td class="<?= ($row['due'] > 0 ? 'text-danger' : 'text-success'); ?>">
              <?= number_format((float)$row['due'], 2); ?>
            </td>
            <td>
              <form method="post" class="d-inline">
                <input type="hidden" name="approve_id" value="<?= (int)$row['student_id']; ?>">
                <button type="submit" class="btn btn-success btn-sm">Approve</button>
              </form>
            </td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    <?php else: ?>
      <p class="text-muted">No unpaid students found.</p>
    <?php endif; ?>
  </div>

  <!-- Approved Students -->
  <div class="card shadow p-3">
    <h4>Approved Students</h4>
    <?php if ($approvedRes && $approvedRes->num_rows > 0): ?>
      <table class="table table-bordered mt-3">
        <thead class="table-dark">
          <tr>
            <th>Student Code</th>
            <th>Name</th>
            <th>Department</th>
            <th>Batch</th>
            <th>Term</th>
            <th>Total Fee</th>
            <th>Paid</th>
            <th>Due</th>
            <th>Approved At</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
        <?php while ($row = $approvedRes->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars($row['student_code']); ?></td>
            <td><?= htmlspecialchars($row['name']); ?></td>
            <td><?= htmlspecialchars($row['department']); ?></td>
            <td><?= htmlspecialchars($row['batch']); ?></td>
            <td><?= htmlspecialchars($row['term']); ?></td>
            <td><?= number_format((float)$row['total_fee'], 2); ?></td>
            <td><?= number_format((float)$row['paid'], 2); ?></td>
            <td class="<?= ($row['due'] > 0 ? 'text-danger' : 'text-success'); ?>">
              <?= number_format((float)$row['due'], 2); ?>
            </td>
            <td><?= htmlspecialchars($row['created_at']); ?></td>
            <td>
              <form method="post" class="d-inline">
                <input type="hidden" name="unapprove_id" value="<?= (int)$row['student_id']; ?>">
                <button type="submit" class="btn btn-danger btn-sm">Unapprove</button>
              </form>
            </td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    <?php else: ?>
      <p class="text-muted">No approved students yet.</p>
    <?php endif; ?>
  </div>

  <a href="logout.php" class="btn btn-outline-secondary mt-4">Logout</a>
</div>
</body>
</html>
