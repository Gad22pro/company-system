<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'connection.php';

$success = "";
$error = "";

$id = (int)($_GET['id'] ?? 0);
if (!$id) {
    header("Location: employees.php");
    exit();
}

// Get employee
$result = mysqli_query($conn, "SELECT * FROM employees WHERE id=$id");
$emp = mysqli_fetch_assoc($result);

if (!$emp) {
    header("Location: employees.php");
    exit();
}

// Update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name  = trim($_POST['full_name']);
    $email      = trim($_POST['email']);
    $phone      = trim($_POST['phone']);
    $department = trim($_POST['department']);
    $salary     = trim($_POST['salary']);

    if (empty($full_name) || empty($email)) {
        $error = "Full name and email are required.";
    } else {
        $sql = "UPDATE employees SET
                    full_name='$full_name',
                    email='$email',
                    phone='$phone',
                    department='$department',
                    salary='$salary'
                WHERE id=$id";
        if (mysqli_query($conn, $sql)) {
            $success = "Employee updated successfully!";
            $emp['full_name']  = $full_name;
            $emp['email']      = $email;
            $emp['phone']      = $phone;
            $emp['department'] = $department;
            $emp['salary']     = $salary;
        } else {
            $error = "Update failed. Email may already be in use.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Employee - CompanyDB</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            background: #eceff1;
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 220px;
            background: #1a237e;
            color: white;
            flex-shrink: 0;
        }

        .sidebar .brand {
            background: #0d1462;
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
            background: rgba(255,255,255,0.1);
            color: white;
        }

        .sidebar .user-info {
            position: fixed;
            bottom: 0;
            width: 220px;
            background: #0d1462;
            padding: 14px 20px;
            font-size: 13px;
        }

        .sidebar .user-info span { display: block; opacity: 0.6; font-size: 12px; }
        .sidebar .user-info a { color: #9fa8da; font-size: 12px; text-decoration: none; }

        .main { flex: 1; padding: 30px; }

        h1 { font-size: 22px; color: #333; margin-bottom: 5px; }
        .sub { color: #888; font-size: 13px; margin-bottom: 20px; }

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

        input:focus, select:focus { border-color: #1a237e; }

        .actions { display: flex; gap: 10px; margin-top: 8px; }

        .btn {
            padding: 10px 22px;
            background: #1a237e;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn:hover { background: #0d1462; }

        .btn-cancel {
            padding: 10px 22px;
            background: #eee;
            color: #333;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            text-decoration: none;
        }

        .btn-cancel:hover { background: #ddd; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="brand">&#128197; CompanyDB</div>
    <a href="dashboard.php">&#127968; Dashboard</a>
    <a href="employees.php" class="active">&#128101; Employees</a>
    <a href="add_employee.php">&#10133; Add Employee</a>
    <div class="user-info">
        <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>
        <span>Administrator</span>
        <a href="logout.php">Logout &rarr;</a>
    </div>
</div>

<div class="main">
    <h1>&#9999; Edit Employee</h1>
    <p class="sub">Editing: <?php echo htmlspecialchars($emp['full_name']); ?></p>

    <?php if ($success): ?><div class="msg-success"><?php echo $success; ?></div><?php endif; ?>
    <?php if ($error): ?><div class="msg-error"><?php echo $error; ?></div><?php endif; ?>

    <div class="form-card">
        <form method="POST">
            <div class="row">
                <div class="field">
                    <label>Full Name *</label>
                    <input type="text" name="full_name" value="<?php echo htmlspecialchars($emp['full_name']); ?>" required>
                </div>
                <div class="field">
                    <label>Email Address *</label>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($emp['email']); ?>" required>
                </div>
            </div>
            <div class="row">
                <div class="field">
                    <label>Phone Number</label>
                    <input type="text" name="phone" value="<?php echo htmlspecialchars($emp['phone'] ?? ''); ?>">
                </div>
                <div class="field">
                    <label>Department</label>
                    <select name="department">
                        <option value="">-- Select --</option>
                        <?php
                        $depts = ['Engineering','Marketing','HR','Finance','Sales','Operations','Design','Legal'];
                        foreach ($depts as $d) {
                            $sel = ($emp['department'] == $d) ? 'selected' : '';
                            echo "<option $sel>$d</option>";
                        }
                        ?>
                    </select>
                </div>
            </div>
            <div class="field" style="max-width:200px">
                <label>Salary (USD)</label>
                <input type="number" name="salary" value="<?php echo htmlspecialchars($emp['salary'] ?? ''); ?>" min="0" step="0.01">
            </div>
            <div class="actions">
                <button type="submit" class="btn">Update Employee</button>
                <a href="employees.php" class="btn-cancel">Cancel</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>
