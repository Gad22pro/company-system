<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'connection.php';

$total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as cnt FROM employees"))['cnt'];
$depts = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(DISTINCT department) as cnt FROM employees"))['cnt'];
$avg   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT AVG(salary) as avg FROM employees"))['avg'];
$recent = mysqli_query($conn, "SELECT * FROM employees ORDER BY created_at DESC LIMIT 5");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - CompanyDB</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 220px;
            background: #e65100;
            color: white;
            padding: 0;
            flex-shrink: 0;
        }

        .sidebar .brand {
            background: #bf360c;
            padding: 20px;
            font-size: 20px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .sidebar a {
            display: block;
            padding: 14px 20px;
            color: rgba(255,255,255,0.85);
            text-decoration: none;
            font-size: 14px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            transition: background 0.2s;
        }

        .sidebar a:hover, .sidebar a.active {
            background: rgba(255,255,255,0.15);
            color: white;
        }

        .sidebar .user-info {
            position: absolute;
            bottom: 0;
            width: 220px;
            background: #bf360c;
            padding: 14px 20px;
            font-size: 13px;
        }

        .sidebar .user-info span { display: block; opacity: 0.7; font-size: 12px; }
        .sidebar .user-info a { color: #ffccbc; font-size: 12px; text-decoration: none; display: inline; padding: 0; border: none; }

        /* Main */
        .main {
            flex: 1;
            padding: 30px;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .top-bar h1 { font-size: 22px; color: #333; }
        .top-bar p { color: #888; font-size: 13px; }

        .btn {
            display: inline-block;
            padding: 9px 18px;
            background: #e65100;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 13px;
            font-weight: bold;
            border: none;
            cursor: pointer;
        }

        .btn:hover { background: #bf360c; }

        /* Cards */
        .cards {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            flex: 1;
            background: white;
            padding: 20px;
            border-radius: 8px;
            border-top: 4px solid #e65100;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .card .num {
            font-size: 36px;
            font-weight: bold;
            color: #e65100;
        }

        .card .lbl {
            color: #888;
            font-size: 13px;
            margin-top: 4px;
        }

        /* Table */
        .section h3 {
            font-size: 16px;
            color: #333;
            margin-bottom: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.07);
        }

        thead th {
            background: #e65100;
            color: white;
            padding: 12px 15px;
            text-align: left;
            font-size: 13px;
        }

        tbody td {
            padding: 11px 15px;
            font-size: 13px;
            color: #444;
            border-bottom: 1px solid #f0f0f0;
        }

        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover { background: #fff8f5; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="brand">&#128197; CompanyDB</div>
    <a href="dashboard.php" class="active">&#127968; Dashboard</a>
    <a href="employees.php">&#128101; Employees</a>
    <a href="add_employee.php">&#10133; Add Employee</a>
    <div class="user-info">
        <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>
        <span>Administrator</span>
        <a href="logout.php">Logout &rarr;</a>
    </div>
</div>

<div class="main">
    <div class="top-bar">
        <div>
            <h1>Dashboard</h1>
            <p>Welcome back, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>
        </div>
        <a href="add_employee.php" class="btn">+ Add Employee</a>
    </div>

    <div class="cards">
        <div class="card">
            <div class="num"><?php echo $total; ?></div>
            <div class="lbl">Total Employees</div>
        </div>
        <div class="card">
            <div class="num"><?php echo $depts; ?></div>
            <div class="lbl">Departments</div>
        </div>
        <div class="card">
            <div class="num">$<?php echo number_format($avg ?? 0, 0); ?></div>
            <div class="lbl">Average Salary</div>
        </div>
    </div>

    <div class="section">
        <h3>Recently Added Employees</h3>
        <table>
            <thead>
                <tr>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Department</th>
                    <th>Date Added</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($recent)): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><?php echo htmlspecialchars($row['department'] ?? '-'); ?></td>
                    <td><?php echo date('d M Y', strtotime($row['created_at'])); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
