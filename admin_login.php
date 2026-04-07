<?php
session_start();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    // Hardcoded admin credentials
    if ($email === 'admin@empowerhr.com' && $password === 'admin123') {
        $_SESSION['user_role'] = 'admin';
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid admin email or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Feedback System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav>
    <h1>EmpowerHR</h1>
    <a href="login.php">Employee Login</a>
</nav>

<div class="container relative">
    <div class="glass-card">
        <h2>Admin Portal</h2>
        <p class="subtitle">Log in to view employee feedback.</p>

        <?php if ($error): ?>
            <p style="color: #ef4444; background: rgba(239, 68, 68, 0.1); padding: 10px; border-radius: 8px; text-align: center; margin-bottom: 20px; border: 1px solid rgba(239, 68, 68, 0.3);"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <form action="admin_login.php" method="POST">
            <div class="form-group">
                <input type="email" name="email" placeholder="Admin Email (admin@empowerhr.com)" required>
            </div>
            
            <div class="form-group">
                <input type="password" name="password" placeholder="Password (admin123)" required>
            </div>
            
            <button type="submit" class="btn-primary" style="background: linear-gradient(135deg, #ef4444, #b91c1c); box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3);">Admin Login</button>
        </form>
    </div>
</div>

</body>
</html>
