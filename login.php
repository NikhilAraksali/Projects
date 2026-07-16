<?php
include('db.php');
include('auth.php');

if (is_logged_in()) {
    header('Location: index.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $statement = mysqli_prepare($conn, 'SELECT id, username, password FROM users WHERE username = ? LIMIT 1');
    if ($statement) {
        mysqli_stmt_bind_param($statement, 's', $username);
        mysqli_stmt_execute($statement);
        $result = mysqli_stmt_get_result($statement);
        $user = mysqli_fetch_assoc($result);

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header('Location: index.php');
            exit();
        }
    }

    $error = 'Invalid username or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In | News Blog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { min-height: 100vh; background: linear-gradient(135deg, #111827, #334155); }
        .login-card { max-width: 430px; border: 0; border-radius: 18px; }
        .brand-mark { width: 52px; height: 52px; display: grid; place-items: center; border-radius: 14px; background: #ffc107; color: #1f2937; font-size: 1.35rem; font-weight: 800; }
    </style>
</head>
<body class="d-flex align-items-center py-5">
    <main class="container">
        <section class="card login-card shadow-lg mx-auto">
            <div class="card-body p-4 p-md-5">
                <div class="brand-mark mb-4">NB</div>
                <h1 class="h3 fw-bold">Welcome back</h1>
                <p class="text-secondary mb-4">Sign in to manage News Blog articles.</p>

                <?php if ($error): ?>
                    <div class="alert alert-danger" role="alert"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control form-control-lg" id="username" name="username" autocomplete="username" required autofocus>
                    </div>
                    <div class="mb-4">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control form-control-lg" id="password" name="password" autocomplete="current-password" required>
                    </div>
                    <button type="submit" class="btn btn-warning btn-lg w-100 fw-semibold">Sign in</button>
                </form>
                <a href="index.php" class="btn btn-link w-100 mt-3 text-secondary text-decoration-none">&larr; Back to news</a>
            </div>
        </section>
    </main>
</body>
</html>
