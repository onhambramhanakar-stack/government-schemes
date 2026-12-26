<?php
declare(strict_types=1);

require_once __DIR__ . '/DBConnection.php';

if (!empty($_SESSION['admin_email'])) {
    redirect('admin_dashboard.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    $statement = $con->prepare('SELECT * FROM admin WHERE email = ? AND password = ?');
    $statement->execute([$email, $password]);
    $admin = $statement->fetch();

    if ($admin) {
        $_SESSION['admin_email'] = $email;
        redirect('admin_dashboard.php');
    }

    $error = 'Invalid Admin Credentials';
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="ISO-8859-1">
<title>Admin Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body {
        background: linear-gradient(to right, #1d3557, #0d3b66);
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .card {
        border-radius: 12px;
        width: 380px;
    }

    .form-control {
        border-radius: 8px;
    }

    .btn-dark {
        border-radius: 8px;
    }
</style>

</head>

<body>

<div class="card shadow p-4">

    <h3 class="text-center mb-3">Admin Login</h3>

    <?php if ($error !== ''): ?>
    <div class="alert alert-danger text-center mt-3">
        <?= h($error) ?>
    </div>
    <?php endif; ?>

    <form method="post">

        <div class="mb-3">
            <input type="email" name="email" class="form-control" placeholder="Admin Email" required>
        </div>

        <div class="mb-3">
            <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>

        <button type="submit" class="btn btn-dark w-100">
            Login as Admin
        </button>

    </form>

    <div class="text-center mt-3">
        <a href="../frontend/index.php">Back to Home</a>
    </div>

</div>

</body>
</html>
