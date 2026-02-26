<?php
session_start();
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/fpdf.php';

// Ensure logged in
if (empty($_SESSION['student_id'])) {
    header('Location: index.php');
    exit;
}

$student_id = $_SESSION['student_id'];

// Fetch student info
$student = get_student_by_student_id($conn, $student_id);
if (!$student) {
    die("Student not found.");
}

// Fetch schedule
$scheduleRes = get_schedule_for_student($conn, $student_id);

// Initialize PDF
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);

// Title
$pdf->Cell(0, 10, 'Admit Card', 0, 1, 'C');
$pdf->Ln(5);

// Student Details
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 8, 'Name: ' . $student['name'], 0, 1);
$pdf->Cell(0, 8, 'Student Code: ' . $student['student_code'], 0, 1);
$pdf->Cell(0, 8, 'Department: ' . ($student['department'] ?? 'N/A'), 0, 1);
$pdf->Cell(0, 8, 'Batch: ' . ($student['batch'] ?? 'N/A'), 0, 1);
$pdf->Ln(5);

// Exam Schedule Header
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(35, 10, 'Course Code', 1);
$pdf->Cell(60, 10, 'Course Name', 1);
$pdf->Cell(25, 10, 'Date', 1);
$pdf->Cell(25, 10, 'Time', 1);
$pdf->Cell(25, 10, 'Room No', 1);
$pdf->Cell(20, 10, 'Seat No', 1);
$pdf->Ln();

// Exam Schedule Rows
$pdf->SetFont('Arial', '', 10);

if ($scheduleRes && $scheduleRes->num_rows > 0) {
    while ($row = $scheduleRes->fetch_assoc()) {
        $pdf->Cell(35, 10, $row['course_code'], 1);
        $pdf->Cell(60, 10, $row['course_name'], 1);
        $pdf->Cell(25, 10, $row['exam_date'], 1);
        $pdf->Cell(25, 10, $row['exam_time'], 1);
        $pdf->Cell(25, 10, $row['room_no'], 1);
        $pdf->Cell(20, 10, $row['seat_no'], 1);
        $pdf->Ln();
    }
} else {
    $pdf->Cell(190, 10, 'No schedule found.', 1, 1, 'C');
}

// Signature Placeholder
$pdf->Ln(20);
$pdf->Cell(0, 10, '____________________', 0, 1, 'R');
$pdf->Cell(0, 10, 'Authority Signature', 0, 1, 'R');

// Output PDF
$pdf->Output('D', 'AdmitCard_' . $student['student_code'] . '.pdf');
