<?php
declare(strict_types=1);

require __DIR__ . '/config/app.php';

if (!empty($_SESSION['user_id'])) {
    redirect('dashboard.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $age = (int) ($_POST['age'] ?? 0);
    $income = trim($_POST['income'] ?? '');
    $state = trim($_POST['state'] ?? '');

    $check = db()->prepare('SELECT id FROM users WHERE email = ?');
    $check->execute([$email]);

    if ($check->fetch()) {
        $error = 'An account with this email already exists.';
    } else {
        $statement = db()->prepare(
            'INSERT INTO users (name, email, password, age, income, state) VALUES (?, ?, ?, ?, ?, ?)'
        );
        $statement->execute([$name, $email, $password, $age, $income, $state]);
        $success = 'Registered successfully. You can login now.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Registration</title>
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
            width: 420px;
        }

        .form-control,
        .btn-primary {
            border-radius: 8px;
        }
    </style>
</head>
<body>
<div class="card shadow p-4">
    <h3 class="text-center mb-3">Register</h3>

    <?php if ($error !== ''): ?>
    <div class="alert alert-danger"><?= h($error) ?></div>
    <?php endif; ?>

    <?php if ($success !== ''): ?>
    <div class="alert alert-success"><?= h($success) ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="mb-2">
            <input type="text" name="name" class="form-control" placeholder="Full Name" required>
        </div>

        <div class="mb-2">
            <input type="email" name="email" class="form-control" placeholder="Email" required>
        </div>

        <div class="mb-2">
            <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>

        <div class="mb-2">
            <input type="number" name="age" class="form-control" placeholder="Age" min="1" required>
        </div>

        <div class="mb-2">
            <input type="text" name="income" class="form-control" placeholder="Income Group (BPL / Middle)" required>
        </div>

        <div class="mb-3">
            <input type="text" name="state" class="form-control" placeholder="State" required>
        </div>

        <button type="submit" class="btn btn-primary w-100">Register</button>
    </form>

    <div class="text-center mt-3">
        <a href="login.php">Already have an account? Login</a>
    </div>
</div>
</body>
</html>
