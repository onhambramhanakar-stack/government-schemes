<?php
declare(strict_types=1);

require __DIR__ . '/config/app.php';

if (!empty($_SESSION['user_id'])) {
    redirect('dashboard.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    $statement = db()->prepare('SELECT id FROM users WHERE email = ? AND password = ?');
    $statement->execute([$email, $password]);
    $user = $statement->fetch();

    if ($user) {
        $_SESSION['user_id'] = (int) $user['id'];
        redirect('dashboard.php');
    }

    $error = 'Invalid email or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #0d3b66, #1d3557);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card {
            border-radius: 12px;
            width: 380px;
        }

        .form-control,
        .btn-primary {
            border-radius: 8px;
        }
    </style>
</head>
<body>
<div class="card shadow p-4">
    <h3 class="text-center mb-3">User Login</h3>

    <?php if ($error !== ''): ?>
    <div class="alert alert-danger"><?= h($error) ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="mb-3">
            <input type="email" name="email" class="form-control" placeholder="Email" required>
        </div>

        <div class="mb-3">
            <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>

        <button type="submit" class="btn btn-primary w-100">Login</button>
    </form>

    <div class="text-center mt-3">
        <a href="register.php">Don't have an account? Register</a>
    </div>
</div>
</body>
</html>
