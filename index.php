<!DOCTYPE html>
<html>

<head>
    <title>NSTP Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>

<body class="d-flex justify-content-center align-items-center min-vh-100" style="background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);">

    <form action="auth/login.php" method="POST" class="bg-white p-4 rounded login-form" style="width:350px">
        <h3 class="text-center mb-3">NSTP Attendance</h3>
        <select name="component" class="form-control mb-2" required>
            <option value="">Select NSTP Component</option>
            <option value="1">ROTC</option>
            <option value="2">CWTS</option>
        </select>
        <input name="email" class="form-control mb-2" placeholder="Email" required>
        <input name="password" type="password" class="form-control mb-3" placeholder="Password" required>
        <button class="btn btn-primary w-100">LOGIN</button>
    </form>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/login.js"></script>

</body>

</html>