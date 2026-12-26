<?php
declare(strict_types=1);

require __DIR__ . '/config/app.php';

$statement = db()->query('SELECT * FROM schemes ORDER BY id DESC');
$schemes = $statement->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Schemes</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; }
        .navbar { background-color: #0d3b66; }
        .card {
            border-radius: 12px;
            transition: 0.3s;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .scheme-title {
            font-weight: bold;
            font-size: 18px;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">Gov Schemes</a>

        <div class="ms-auto">
            <?php if (!empty($_SESSION['user_id'])): ?>
            <a href="dashboard.php" class="btn btn-light btn-sm">Dashboard</a>
            <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
            <?php else: ?>
            <a href="login.php" class="btn btn-light btn-sm">Login</a>
            <a href="register.php" class="btn btn-warning btn-sm">Register</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <h3 class="mb-4">Available Schemes</h3>

    <div class="row">
        <?php foreach ($schemes as $scheme): ?>
        <div class="col-md-4 mb-4">
            <div class="card shadow p-3 h-100">
                <div class="scheme-title"><?= h($scheme['name']) ?></div>
                <p class="text-muted mb-2">Category: <?= h($scheme['category']) ?></p>
                <p class="mb-2">Age: <?= (int) $scheme['min_age'] ?> - <?= (int) $scheme['max_age'] ?></p>
                <p class="mb-2">State: <?= h($scheme['state']) ?></p>
                <p><b>Description:</b> <?= h($scheme['description']) ?></p>
                <p><b>Benefits:</b> <?= h($scheme['benefits']) ?></p>
                <p><b>Eligibility:</b> <?= h($scheme['eligibility']) ?></p>
                <p><b>Documents Required:</b> <?= h($scheme['documents']) ?></p>
                <a href="apply.php?scheme_id=<?= (int) $scheme['id'] ?>" class="btn btn-primary w-100 mt-auto">
                    Apply Now
                </a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
</body>
</html>
