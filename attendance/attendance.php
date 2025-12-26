<?php
session_start();
include "../config/db.php";

/* DEFAULT VALUES */
$component_id = intval($_GET['component_id'] ?? $_SESSION['component_id'] ?? 1);

/* GET COMPONENT */
$stmt = $conn->prepare("SELECT * FROM nstp_components WHERE id=?");
$stmt->bind_param("i", $component_id);
$stmt->execute();
$result = $stmt->get_result();
$component = $result->fetch_assoc();
if (!$component) {
    die("Component not found.");
}
$stmt->close();

/* GET PROFESSORS */
$professors = $conn->query("SELECT * FROM professors");

/* TOTAL STUDENTS */
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM students WHERE component_id=?");
$stmt->bind_param("i", $component_id);
$stmt->execute();
$totalStudents = $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();

/* SUMMARY */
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

/* DEFAULT DATE */
$attendanceDate = date('Y-m-d');

/* HANDLE SAVE */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $professor_id = $_POST['professor_id'];
    $attendance_date = $_POST['attendance_date'];
    $subject = $component['name'];

    foreach ($_POST['attendance'] as $student_id => $status) {

        $check = $conn->prepare("SELECT id FROM attendance_records WHERE student_id = ? AND attendance_date = ?");
        $check->bind_param("is", $student_id, $attendance_date);
        $check->execute();
        if ($check->get_result()->num_rows == 0) {
            $stmt = $conn->prepare("INSERT INTO attendance_records (student_id, professor_id, component_id, subject, attendance_date, status) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("iiisss", $student_id, $professor_id, $component_id, $subject, $attendance_date, $status);
            $stmt->execute();
            $stmt->close();
        }
        $check->close();
    }
    echo "<script>alert('Attendance saved successfully!');</script>";
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>NSTP-Attendance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>

<body class="bg-light <?php echo strtolower($component['name']); ?>-theme">

    <nav class="navbar navbar-dark bg-primary px-3">
        <span class="navbar-brand">NSTP Attendance</span>
        <a href="../auth/logout.php" class="btn btn-warning">Logout</a>
    </nav>

    <!-- SUMMARY OVERVIEW -->
    <div class="container mt-4">
        <h1 class="text-center mb-4">ATTENDANCE FOR : <?= strtoupper($component['name']) ?></h1>
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card text-center bg-light">
                    <div class="card-body">
                        <h5 class="card-title">Total Students</h5>
                        <p class="card-text fs-3 text-primary"><?= $totalStudents ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center bg-light">
                    <div class="card-body">
                        <h5 class="card-title">Total Records</h5>
                        <p class="card-text fs-3 text-info"><?= $total_records ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center bg-light">
                    <div class="card-body">
                        <h5 class="card-title">Present</h5>
                        <p class="card-text fs-3 text-success"><?= $present_count ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center bg-light">
                    <div class="card-body">
                        <h5 class="card-title">Absent</h5>
                        <p class="card-text fs-3 text-danger"><?= $absent_count ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container mt-4 bg-white p-4 rounded shadow">

        <!-- TITLE -->
        <h2 class="fw-bold mb-4 text-uppercase text-primary">
            ATTENDANCE FOR <?= strtoupper($component['name']) ?>
        </h2>

        <!-- PROFESSOR & DATE -->
        <form method="POST">
            <div class="row mb-4">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Select Professor:</label>
                    <select name="professor_id" class="form-select" required>
                        <?php
                        $professors->data_seek(0); // Reset pointer
                        while ($p = $professors->fetch_assoc()): ?>
                            <option value="<?= $p['id'] ?>"><?= $p['name'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Select Date</label>
                    <input
                        type="date"
                        name="attendance_date"
                        value="<?= $attendanceDate ?>"
                        class="form-control bg-warning fw-bold" required>
                </div>
            </div>

            <!-- COMPONENT + TOTAL + BUTTONS -->
            <div class="d-flex justify-content-between align-items-center mb-3">

                <div class="fs-4 fw-bold text-dark">
                    <?= $component['name'] ?>
                </div>

                <div class="fs-5">
                    <span class="fw-semibold">Total Student = </span>
                    <span class="text-primary fw-bold"><?= $totalStudents ?></span>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4">
                        Save
                    </button>
                    <a href="../report/report.php?component_id=<?= $component_id ?>" class="btn btn-danger px-4">
                        Report
                    </a>
                </div>

            </div>

            <div class="container mt-4">
                <h4>Mark Attendance</h4>


                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>Student ID</th>
                            <th>Name</th>
                            <th>Program</th>
                            <th>Component</th>
                            <th>Attendance Mark</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $students = $conn->query("SELECT * FROM students WHERE component_id=$component_id");
                        while ($s = $students->fetch_assoc()):
                        ?>
                            <tr>
                                <td><?= $s['student_id'] ?></td>
                                <td><?= $s['name'] ?></td>
                                <td><?= $s['program'] ?></td>
                                <td><?= $component['name'] ?></td>
                                <td>
                                    <select name="attendance[<?= $s['id'] ?>]" class="form-select">
                                        <option value="Absent">Absent</option>
                                        <option value="Present">Present</option>
                                    </select>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
        </form>

    </div>

    </div>

    <script>
        setInterval(() => {
            location.reload();
        }, 10000); // Refresh every 10 seconds for live update
    </script>

</body>

</html>