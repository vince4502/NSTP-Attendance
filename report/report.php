<?php
session_start();
include "../config/db.php";

$component_id = intval($_GET['component_id'] ?? 1);
$stmt = $conn->prepare("SELECT * FROM nstp_components WHERE id=?");
$stmt->bind_param("i", $component_id);
$stmt->execute();
$result = $stmt->get_result();
$component = $result->fetch_assoc();
if (!$component) {
    die("Component not found.");
}
$stmt->close();

// Summary: Total attendance records, present, absent
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM attendance_records WHERE component_id=?");
$stmt->bind_param("i", $component_id);
$stmt->execute();
$total_records = $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();

$stmt = $conn->prepare("SELECT COUNT(*) as total FROM attendance_records WHERE component_id=? AND status='Present'");
$stmt->bind_param("i", $component_id);
$stmt->execute();
$present_count = $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();

$stmt = $conn->prepare("SELECT COUNT(*) as total FROM attendance_records WHERE component_id=? AND status='Absent'");
$stmt->bind_param("i", $component_id);
$stmt->execute();
$absent_count = $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();

// For live update, perhaps use AJAX, but for now static
?>

<!DOCTYPE html>
<html>
<head>
    <title>Report</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light <?php echo strtolower($component['name']); ?>-theme">
    <nav class="navbar navbar-dark bg-primary px-3">
        <span class="navbar-brand">NSTP Attendance - Report</span>
        <a href="../attendance/attendance.php?component_id=<?= $component_id ?>" class="btn btn-warning">Back to Attendance</a>
    </nav>
    <div class="container mt-4 bg-white p-4 rounded shadow">
        <h2 class="fw-bold mb-4 text-uppercase text-primary">Report for <?= strtoupper($component['name']) ?></h2>

        <div id="summary" class="row mb-4">
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <h5 class="card-title">Total Records</h5>
                        <p class="card-text fs-3 text-primary"><?= $total_records ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <h5 class="card-title">Present</h5>
                        <p class="card-text fs-3 text-success"><?= $present_count ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <h5 class="card-title">Absent</h5>
                        <p class="card-text fs-3 text-danger"><?= $absent_count ?></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex gap-2 mb-4">
            <a href="download_full.php?component_id=<?= $component_id ?>" class="btn btn-primary">Download Full Report (Semester)</a>
            <a href="download_summary.php?component_id=<?= $component_id ?>" class="btn btn-secondary">Download Summary (Month)</a>
        </div>

        <h4>Recent Attendance</h4>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Student ID</th>
                    <th>Name</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $recent = $conn->query("SELECT ar.attendance_date, s.student_id, s.name, ar.status FROM attendance_records ar JOIN students s ON ar.student_id = s.id WHERE ar.component_id=$component_id ORDER BY ar.attendance_date DESC LIMIT 20");
                while ($r = $recent->fetch_assoc()):
                ?>
                    <tr>
                        <td><?= $r['attendance_date'] ?></td>
                        <td><?= $r['student_id'] ?></td>
                        <td><?= $r['name'] ?></td>
                        <td class="<?= $r['status'] == 'Present' ? 'text-success' : 'text-danger' ?>"><?= $r['status'] ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <script>
        setInterval(() => {
            location.reload();
        }, 10000); // Refresh every 10 seconds for live update
    </script>
</body>
</html>