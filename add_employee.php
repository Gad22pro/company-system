<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'connection.php';

$success = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name  = trim($_POST['full_name']);
    $email      = trim($_POST['email']);
    $phone      = trim($_POST['phone']);
    $department = trim($_POST['department']);
    $salary     = trim($_POST['salary']);

    if (empty($full_name) || empty($email)) {
        $error = "Full name and email are required.";
    } else {
        $sql = "INSERT INTO employees (full_name, email, phone, department, salary)
                VALUES ('$full_name', '$email', '$phone', '$department', '$salary')";
        if (mysqli_query($conn, $sql)) {
            $success = "Employee added successfully!";
        } else {
            $error = "Failed to add employee. Email may already exist.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Employee - CompanyDB</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            background: #e0f7f4;
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 220px;
            background: #00695c;
            color: white;
            flex-shrink: 0;
        }

        .sidebar .brand {
            background: #004d40;
            padding: 20px;
            font-size: 20px;
            font-weight: bold;
        }

        .sidebar a {
            display: block;
            padding: 14px 20px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            font-size: 14px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar a:hover, .sidebar a.active {
            background: rgba(255,255,255,0.12);
            color: white;
        }

        .sidebar .user-info {
            position: fixed;
            bottom: 0;
            width: 220px;
            background: #004d40;
            padding: 14px 20px;
            font-size: 13px;
        }

        .sidebar .user-info span { display: block; opacity: 0.6; font-size: 12px; }
        .sidebar .user-info a { color: #b2dfdb; font-size: 12px; text-decoration: none; }

        .main { flex: 1; padding: 30px; }

        h1 { font-size: 22px; color: #333; margin-bottom: 20px; }

        .form-card {
            background: white;
            padding: 30px;
            border-radius: 8px;
            max-width: 600px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }

        .msg-success {
            background: #e8f5e9;
            color: #2e7d32;
            padding: 10px 14px;
            border-left: 4px solid #4caf50;
            border-radius: 4px;
            margin-bottom: 16px;
            font-size: 13px;
        }

        .msg-error {
            background: #fdecea;
            color: #c0392b;
            padding: 10px 14px;
            border-left: 4px solid #c0392b;
            border-radius: 4px;
            margin-bottom: 16px;
            font-size: 13px;
        }

        .row { display: flex; gap: 16px; }
        .row .field { flex: 1; }

        .field { margin-bottom: 16px; }

        label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            color: #555;
            margin-bottom: 5px;
        }

        input, select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
            outline: none;
        }

        input:focus, select:focus { border-color: #00897b; }

        .actions { display: flex; gap: 10px; margin-top: 8px; }

        .btn {
            padding: 10px 22px;
            background: #00695c;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn:hover { background: #004d40; }

        .btn-cancel {
            padding: 10px 22px;
            background: #eee;
            color: #333;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-cancel:hover { background: #ddd; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="brand">&#128197; CompanyDB</div>
    <a href="dashboard.php">&#127968; Dashboard</a>
    <a href="employees.php">&#128101; Employees</a>
    <a href="add_employee.php" class="active">&#10133; Add Employee</a>
    <div class="user-info">
        <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>
        <span>Administrator</span>
        <a href="logout.php">Logout &rarr;</a>
    </div>
</div>

<div class="main">
    <h1>&#10133; Add New Employee</h1>

    <?php if ($success): ?><div class="msg-success"><?php echo $success; ?> <a href="employees.php">View all &rarr;</a></div><?php endif; ?>
    <?php if ($error): ?><div class="msg-error"><?php echo $error; ?></div><?php endif; ?>

    <div class="form-card">
        <form method="POST">
            <div class="row">
                <div class="field">
                    <label>Full Name *</label>
                    <input type="text" name="full_name" placeholder="e.g. John Doe" required>
                </div>
                <div class="field">
                    <label>Email Address *</label>
                    <input type="email" name="email" placeholder="john@company.com" required>
                </div>
            </div>
            <div class="row">
                <div class="field">
                    <label>Phone Number</label>
                    <input type="text" name="phone" placeholder="e.g. 0781234567">
                </div>
                <div class="field">
                    <label>Department</label>
                    <select name="department">
                        <option value="">-- Select --</option>
                        <option>Engineering</option>
                        <option>Marketing</option>
                        <option>HR</option>
                        <option>Finance</option>
                        <option>Sales</option>
                        <option>Operations</option>
                        <option>Design</option>
                        <option>Legal</option>
                    </select>
                </div>
            </div>
            <div class="field" style="max-width:200px">
                <label>Salary (USD)</label>
                <input type="number" name="salary" placeholder="e.g. 50000" min="0" step="0.01">
            </div>
            <div class="actions">
                <button type="submit" class="btn">Save Employee</button>
                <a href="employees.php" class="btn-cancel">Cancel</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>
