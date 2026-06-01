<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'connection.php';

$success = "";
$error = "";

// Delete employee
if (isset($_POST['delete_id'])) {
    $id = (int)$_POST['delete_id'];
    if (mysqli_query($conn, "DELETE FROM employees WHERE id=$id")) {
        $success = "Employee deleted successfully.";
    } else {
        $error = "Failed to delete employee.";
    }
}

$result = mysqli_query($conn, "SELECT * FROM employees ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Employees - CompanyDB</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            background: #f0f0f5;
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 220px;
            background: #4a148c;
            color: white;
            flex-shrink: 0;
        }

        .sidebar .brand {
            background: #38006b;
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
            background: #38006b;
            padding: 14px 20px;
            font-size: 13px;
        }

        .sidebar .user-info span { display: block; opacity: 0.6; font-size: 12px; }
        .sidebar .user-info a { color: #e1bee7; font-size: 12px; text-decoration: none; }

        .main { flex: 1; padding: 30px; }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .top-bar h1 { font-size: 22px; color: #333; }

        .btn {
            display: inline-block;
            padding: 9px 18px;
            background: #4a148c;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 13px;
            font-weight: bold;
            border: none;
            cursor: pointer;
        }

        .btn:hover { background: #38006b; }
        .btn-edit { background: #1565c0; padding: 5px 12px; font-size: 12px; }
        .btn-edit:hover { background: #0d47a1; }
        .btn-del { background: #c62828; padding: 5px 12px; font-size: 12px; }
        .btn-del:hover { background: #b71c1c; }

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

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        thead th {
            background: #4a148c;
            color: white;
            padding: 12px 14px;
            text-align: left;
            font-size: 13px;
        }

        tbody td {
            padding: 11px 14px;
            font-size: 13px;
            color: #444;
            border-bottom: 1px solid #f0f0f0;
        }

        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover { background: #f9f5ff; }

        .actions { display: flex; gap: 6px; }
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
    <div class="top-bar">
        <h1>&#128101; All Employees</h1>
        <a href="add_employee.php" class="btn">+ Add Employee</a>
    </div>

    <?php if ($success): ?><div class="msg-success"><?php echo $success; ?></div><?php endif; ?>
    <?php if ($error): ?><div class="msg-error"><?php echo $error; ?></div><?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Department</th>
                <th>Salary</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($result) == 0): ?>
            <tr><td colspan="7" style="text-align:center; padding:20px; color:#999;">No employees found.</td></tr>
            <?php else: ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo htmlspecialchars($row['phone'] ?? '-'); ?></td>
                <td><?php echo htmlspecialchars($row['department'] ?? '-'); ?></td>
                <td>$<?php echo number_format($row['salary'], 2); ?></td>
                <td>
                    <div class="actions">
                        <a href="edit_employee.php?id=<?php echo $row['id']; ?>" class="btn btn-edit">Edit</a>
                        <form method="POST" onsubmit="return confirm('Delete this employee?');" style="display:inline;">
                            <input type="hidden" name="delete_id" value="<?php echo $row['id']; ?>">
                            <button type="submit" class="btn btn-del">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endwhile; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>
