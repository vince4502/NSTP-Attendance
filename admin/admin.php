<?php
session_start();
include "../config/db.php";
if ($_SESSION['role'] !== 'admin') die("Access Denied");

// Handle add professor
if (isset($_POST['add_professor'])) {
    $name = $_POST['prof_name'];
    $email = $_POST['prof_email'];
    $stmt = $conn->prepare("INSERT INTO professors (name, email) VALUES (?, ?)");
    $stmt->bind_param("ss", $name, $email);
    $stmt->execute();
    $stmt->close();
    header("Location: admin.php"); // Refresh
}

// Handle add student
if (isset($_POST['add_student'])) {
    $student_id = $_POST['student_id'];
    $name = $_POST['name'];
    $program = $_POST['program'];
    $component_id = $_POST['component_id'];
    $stmt = $conn->prepare("INSERT INTO students (student_id, name, program, component_id) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssi", $student_id, $name, $program, $component_id);
    $stmt->execute();
    $stmt->close();
}

if (isset($_FILES['csv_file'])) {
    $file = $_FILES['csv_file']['tmp_name'];
    if (($handle = fopen($file, "r")) !== FALSE) {
        fgetcsv($handle); // skip header

        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
            $student_id = $data[0];
            $name       = $data[1];
            $program    = $data[2];
            $component  = strtolower($data[3]) == 'rotc' ? 1 : 2; // map ROTC/CWTS to ID

            $stmt = $conn->prepare("INSERT INTO students (student_id, name, program, component_id) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("sssi", $student_id, $name, $program, $component);
            $stmt->execute();
            $stmt->close();
        }
        fclose($handle);
        echo "<div class='alert alert-success'>Students imported successfully!</div>";
    }
}
// Handle student delete
if (isset($_POST['delete_student_id'])) {
    $id = $_POST['delete_student_id'];
    $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    // Refresh the page after delete
    header("Location: admin.php");
    exit;
}



// Get professors for dropdown
$professors_result = $conn->query("SELECT * FROM professors");
$professors = [];
while ($prof = $professors_result->fetch_assoc()) {
    $professors[] = $prof;
}

// Get students
$students = $conn->query("SELECT s.*, c.name as component_name FROM students s JOIN nstp_components c ON s.component_id = c.id");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - NSTP Attendance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>

<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">NSTP Admin</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="../attendance/attendance.php">Attendance</a>
                <a class="nav-link" href="../auth/logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2 class="mb-4">Admin Panel</h2>

        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5>Add Student</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <input type="text" name="student_id" class="form-control" placeholder="Student ID" required>
                            </div>
                            <div class="mb-3">
                                <input type="text" name="name" class="form-control" placeholder="Name" required>
                            </div>
                            <div class="mb-3">
                                <input type="text" name="program" class="form-control" placeholder="Program" required>
                            </div>
                            <div class="mb-3">
                                <select name="component_id" class="form-control" required>
                                    <option value="">Select Component</option>
                                    <option value="1">ROTC</option>
                                    <option value="2">CWTS</option>
                                </select>
                            </div>
                            <button type="submit" name="add_student" class="btn btn-primary">Add Student</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5>Import Students (CSV)</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <input type="file" name="csv_file" class="form-control" accept=".csv" required>
                            </div>
                            <p class="text-muted small">CSV format: student_id,name,program,component_id</p>
                            <button type="submit" class="btn btn-secondary">Import</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header">
                <h5>Students List</h5>
            </div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Student ID</th>
                            <th>Name</th>
                            <th>Program</th>
                            <th>Component</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($student = $students->fetch_assoc()): ?>
                            <tr>
                                <td><?= $student['student_id'] ?></td>
                                <td><?= $student['name'] ?></td>
                                <td><?= $student['program'] ?></td>
                                <td><?= $student['component_name'] ?></td>
                                <td>
                                    <form method="POST" style="display:inline-block;">
                                        <input type="hidden" name="delete_student_id" value="<?= $student['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                    </form>
                                </td>

                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5>Manage Professors</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <input type="text" name="prof_name" class="form-control" placeholder="Professor Name" required>
                            </div>
                            <div class="mb-3">
                                <input type="email" name="prof_email" class="form-control" placeholder="Email" required>
                            </div>
                            <button type="submit" name="add_professor" class="btn btn-primary">Add Professor</button>
                        </form>
                        <ul class="list-group mt-3">
                            <?php foreach ($professors as $prof): ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <?= $prof['name'] ?> (<?= $prof['email'] ?>)
                                    <div>
                                        <button class="btn btn-sm btn-warning">Edit</button>
                                        <button class="btn btn-sm btn-danger">Delete</button>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

<?php $conn->close(); ?>