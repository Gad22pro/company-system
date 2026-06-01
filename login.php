<?php
session_start();
include 'connection.php';

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $error = "Please fill in all fields.";
    } else {
        $sql = "SELECT * FROM users WHERE username='$username' OR email='$username'";
        $result = mysqli_query($conn, $sql);
        $user = mysqli_fetch_assoc($result);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['username'] = $user['username'];
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid username or password.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - CompanyDB</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #2e7d32, #1b5e20);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .box {
            background: #fff;
            padding: 40px;
            border-radius: 10px;
            width: 380px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.25);
        }

        .logo {
            text-align: center;
            margin-bottom: 6px;
        }

        .logo span {
            display: inline-block;
            background: #2e7d32;
            color: white;
            width: 55px;
            height: 55px;
            border-radius: 50%;
            font-size: 26px;
            line-height: 55px;
        }

        .box h2 {
            text-align: center;
            color: #2e7d32;
            margin-bottom: 6px;
            font-size: 24px;
        }

        .box p.sub {
            text-align: center;
            color: #999;
            font-size: 13px;
            margin-bottom: 24px;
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

        label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            color: #555;
            margin-bottom: 5px;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            margin-bottom: 16px;
            outline: none;
            transition: border 0.2s;
        }

        input:focus { border-color: #2e7d32; }

        button {
            width: 100%;
            padding: 12px;
            background: #2e7d32;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.2s;
        }

        button:hover { background: #1b5e20; }

        .hint {
            background: #f1f8e9;
            border: 1px dashed #aed581;
            padding: 8px 12px;
            border-radius: 4px;
            font-size: 12px;
            color: #558b2f;
            margin-top: 14px;
            text-align: center;
        }

        .link {
            text-align: center;
            margin-top: 16px;
            font-size: 13px;
            color: #888;
        }

        .link a { color: #2e7d32; text-decoration: none; font-weight: bold; }
        .link a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="box">
    <div class="logo"><span>&#128196;</span></div>
    <h2>CompanyDB</h2>
    <p class="sub">Sign in to your admin account</p>

    <?php if ($error): ?>
        <div class="msg-error"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Username or Email</label>
        <input type="text" name="username" value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>" placeholder="Enter username" required>

        <label>Password</label>
        <input type="password" name="password" placeholder="Enter password" required>

        <button type="submit">Login</button>
    </form>

    <div class="hint">Default: <strong>admin</strong> / <strong>admin123</strong></div>
    <div class="link">No account? <a href="register.php">Register here</a></div>
</div>

</body>
</html>
