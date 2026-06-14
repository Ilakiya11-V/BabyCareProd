<?php
session_start();

if (!empty($_SESSION['user_logged_in'])) {
    header('Location: index.html');
    exit;
}

$error = $_SESSION['user_auth_error'] ?? '';
unset($_SESSION['user_auth_error']);
$next = $_GET['next'] ?? 'index.html';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>User Login | BabyCare</title>
    <link rel="stylesheet" href="style.css" />
</head>
<body>
    <header class="site-header">
        <div class="container">
            <a class="logo" href="user-login.php">BabyCare</a>
            <nav>
                <a href="login.php">Admin</a>
            </nav>
        </div>
    </header>

    <main class="container page-content centered-page">
        <div class="panel auth-panel">
            <h1>User Login</h1>
            <?php if ($error): ?>
                <div class="alert"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <form method="post" action="authenticate-user.php" class="auth-form">
                <input type="hidden" name="next" value="<?php echo htmlspecialchars($next); ?>" />
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required />
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required />
                <button type="submit" class="btn">Login</button>
            </form>
            <p class="small-text">Use <strong>user</strong> / <strong>user123</strong> to open the shop.</p>
            <p class="small-text">Admin staff can use the <a class="text-link" href="login.php">admin login</a>.</p>
        </div>
    </main>

    <footer class="site-footer">
        <div class="container">
            <p>BabyCare Customer Login</p>
        </div>
    </footer>
</body>
</html>
