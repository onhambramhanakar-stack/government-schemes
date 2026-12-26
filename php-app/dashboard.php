<?php
declare(strict_types=1);

require __DIR__ . '/config/app.php';

require_user();

$userId = (int) $_SESSION['user_id'];

$countStatement = db()->prepare(
    "SELECT
        COUNT(*) AS total,
        SUM(CASE WHEN status = 'Approved' THEN 1 ELSE 0 END) AS approved,
        SUM(CASE WHEN status = 'Submitted' THEN 1 ELSE 0 END) AS pending
     FROM applications
     WHERE user_id = ?"
);
$countStatement->execute([$userId]);
$counts = $countStatement->fetch() ?: ['total' => 0, 'approved' => 0, 'pending' => 0];

$applicationsStatement = db()->prepare(
    'SELECT s.name, a.status
     FROM applications a
     JOIN schemes s ON a.scheme_id = s.id
     WHERE a.user_id = ?
     ORDER BY a.id DESC'
);
$applicationsStatement->execute([$userId]);
$applications = $applicationsStatement->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; }

        .sidebar {
            min-height: 100vh;
            background: #0d3b66;
            color: white;
            padding: 20px;
        }

        .sidebar a {
            color: white;
            display: block;
            margin: 10px 0;
            text-decoration: none;
        }

        .card { border-radius: 10px; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 sidebar">
            <h4>User Panel</h4>
            <a href="dashboard.php">Dashboard</a>
            <a href="schemes.php">Browse Schemes</a>
            <a href="logout.php">Logout</a>
        </div>

        <div class="col-md-10 p-4">
            <h3 class="mb-4">Dashboard Overview</h3>

            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card p-3 shadow text-center">
                        <h5>Total Applications</h5>
                        <h3><?= (int) $counts['total'] ?></h3>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card p-3 shadow text-center">
                        <h5>Approved</h5>
                        <h3><?= (int) $counts['approved'] ?></h3>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card p-3 shadow text-center">
                        <h5>Pending</h5>
                        <h3><?= (int) $counts['pending'] ?></h3>
                    </div>
                </div>
            </div>

            <div class="card p-3 shadow">
                <h5>Your Applications</h5>

                <table class="table table-striped mt-3">
                    <tr>
                        <th>Scheme</th>
                        <th>Status</th>
                    </tr>
                    <?php foreach ($applications as $application): ?>
                    <tr>
                        <td><?= h($application['name']) ?></td>
                        <td>
                            <span class="badge bg-<?= badge_class($application['status']) ?>">
                                <?= h($application['status']) ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if ($applications === []): ?>
                    <tr>
                        <td colspan="2" class="text-center text-muted">No applications yet.</td>
                    </tr>
                    <?php endif; ?>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>
