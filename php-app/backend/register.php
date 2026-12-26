<?php
declare(strict_types=1);

require_once __DIR__ . '/DBConnection.php';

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

    $check = $con->prepare('SELECT id FROM users WHERE email = ?');
    $check->execute([$email]);

    if ($check->fetch()) {
        $error = 'Email already registered.';
    } else {
        $statement = $con->prepare(
            'INSERT INTO users(name,email,password,age,income,state) VALUES(?,?,?,?,?,?)'
        );
        $statement->execute([$name, $email, $password, $age, $income, $state]);
        $success = 'Registered Successfully!';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="ISO-8859-1">
<title>User Registration</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body {
        background: linear-gradient(to right, #0d3b66, #1d3557);
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .card {
        border-radius: 12px;
        width: 400px;
    }

    .form-control {
        border-radius: 8px;
    }

    .btn-primary {
        border-radius: 8px;
    }
</style>

</head>

<body>

<div class="card shadow p-4">

    <h3 class="text-center mb-3"> Register</h3>

    <?php if ($error !== ''): ?>
    <div class="alert alert-danger text-center mt-3">
         <?= h($error) ?>
    </div>
    <?php endif; ?>

    <?php if ($success !== ''): ?>
    <div class="alert alert-success text-center mt-3">
         <?= h($success) ?>
    </div>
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
            <input type="number" name="age" class="form-control" placeholder="Age" required>
        </div>

        <div class="mb-2">
            <input type="text" name="income" class="form-control" placeholder="Income Group (BPL / Middle)" required>
        </div>

        <div class="mb-3">
            <input type="text" name="state" class="form-control" placeholder="State" required>
        </div>

        <button type="submit" class="btn btn-primary w-100">
            Register
        </button>

    </form>

    <div class="text-center mt-3">
        <a href="login.php">Already have an account? Login</a>
    </div>

</div>

</body>
</html>
