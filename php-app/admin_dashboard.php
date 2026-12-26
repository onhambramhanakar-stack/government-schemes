<?php
declare(strict_types=1);

require __DIR__ . '/config/app.php';

require_admin();

$db = db();

$totals = $db->query(
    "SELECT
        COUNT(*) AS total,
        SUM(CASE WHEN status = 'Approved' THEN 1 ELSE 0 END) AS approved,
        SUM(CASE WHEN status = 'Rejected' THEN 1 ELSE 0 END) AS rejected,
        SUM(CASE WHEN status = 'Submitted' THEN 1 ELSE 0 END) AS pending
     FROM applications"
)->fetch() ?: ['total' => 0, 'approved' => 0, 'rejected' => 0, 'pending' => 0];

$schemeRows = $db->query(
    'SELECT s.name, COUNT(a.id) AS total
     FROM applications a
     JOIN schemes s ON a.scheme_id = s.id
     GROUP BY s.name
     ORDER BY s.name'
)->fetchAll();

$applications = $db->query(
    'SELECT a.id, a.user_id, s.name, a.status
     FROM applications a
     JOIN schemes s ON a.scheme_id = s.id
     ORDER BY a.id DESC'
)->fetchAll();

$schemeNames = array_map(static fn(array $row): string => $row['name'], $schemeRows);
$schemeCounts = array_map(static fn(array $row): int => (int) $row['total'], $schemeRows);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { background-color: #f4f6f9; }

        .sidebar {
            min-height: 100vh;
            background: #1d3557;
            color: white;
            padding: 20px;
        }

        .sidebar a {
            color: white;
            display: block;
            margin: 12px 0;
            text-decoration: none;
        }

        .card {
            border-radius: 12px;
        }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 sidebar">
            <h4>Admin Panel</h4>
            <a href="admin_dashboard.php">Dashboard</a>
            <a href="index.php">Home</a>
            <a href="logout.php">Logout</a>
        </div>

        <div class="col-md-10 p-4">
            <h3 class="mb-4">Admin Overview</h3>

            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card p-3 text-center shadow">
                        <h6>Total Applications</h6>
                        <h3><?= (int) $totals['total'] ?></h3>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card p-3 text-center shadow">
                        <h6>Approved</h6>
                        <h3><?= (int) $totals['approved'] ?></h3>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card p-3 text-center shadow">
                        <h6>Rejected</h6>
                        <h3><?= (int) $totals['rejected'] ?></h3>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card p-3 text-center shadow">
                        <h6>Pending</h6>
                        <h3><?= (int) $totals['pending'] ?></h3>
                    </div>
                </div>
            </div>

            <div class="card p-3 shadow">
                <h5>All Applications</h5>
                <table class="table table-bordered mt-3">
                    <tr>
                        <th>User ID</th>
                        <th>Scheme</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                    <?php foreach ($applications as $application): ?>
                    <tr>
                        <td><?= (int) $application['user_id'] ?></td>
                        <td><?= h($application['name']) ?></td>
                        <td>
                            <span class="badge bg-<?= badge_class($application['status']) ?>">
                                <?= h($application['status']) ?>
                            </span>
                        </td>
                        <td>
                            <a class="btn btn-success btn-sm" href="update_status.php?id=<?= (int) $application['id'] ?>&status=Approved">Approve</a>
                            <a class="btn btn-danger btn-sm" href="update_status.php?id=<?= (int) $application['id'] ?>&status=Rejected">Reject</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if ($applications === []): ?>
                    <tr>
                        <td colspan="4" class="text-center text-muted">No applications found.</td>
                    </tr>
                    <?php endif; ?>
                </table>
            </div>

            <br>

            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="card p-3 shadow">
                        <h5>Applications per Scheme</h5>
                        <canvas id="barChart"></canvas>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card p-3 shadow">
                        <h5>Status Distribution</h5>
                        <canvas id="pieChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const schemeLabels = <?= json_encode($schemeNames, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
const schemeCounts = <?= json_encode($schemeCounts, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
const statusCounts = <?= json_encode([(int) $totals['approved'], (int) $totals['rejected'], (int) $totals['pending']]) ?>;

new Chart(document.getElementById('barChart'), {
    type: 'bar',
    data: {
        labels: schemeLabels,
        datasets: [{
            label: 'Applications',
            data: schemeCounts
        }]
    }
});

new Chart(document.getElementById('pieChart'), {
    type: 'pie',
    data: {
        labels: ['Approved', 'Rejected', 'Pending'],
        datasets: [{
            data: statusCounts
        }]
    }
});
</script>
</body>
</html>
