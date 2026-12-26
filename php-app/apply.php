<?php
declare(strict_types=1);

require __DIR__ . '/config/app.php';

require_user();

$userId = (int) $_SESSION['user_id'];
$schemeId = (int) ($_GET['scheme_id'] ?? 0);

if ($schemeId <= 0) {
    redirect('schemes.php');
}

$schemeStatement = db()->prepare('SELECT * FROM schemes WHERE id = ?');
$schemeStatement->execute([$schemeId]);
$scheme = $schemeStatement->fetch();

if (!$scheme) {
    redirect('schemes.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $checkStatement = db()->prepare('SELECT id FROM applications WHERE user_id = ? AND scheme_id = ?');
    $checkStatement->execute([$userId, $schemeId]);

    if ($checkStatement->fetch()) {
        $error = 'You have already applied for this scheme.';
    } else {
        $applyStatement = db()->prepare(
            'INSERT INTO applications (user_id, scheme_id, status) VALUES (?, ?, ?)'
        );
        $applyStatement->execute([$userId, $schemeId, 'Submitted']);
        $success = 'Application submitted successfully.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Apply for Scheme</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; }
        .card { border-radius: 12px; }
    </style>
</head>
<body>
<div class="container mt-5">
    <div class="card shadow p-4">
        <h2 class="mb-3"><?= h($scheme['name']) ?></h2>
        <p><b>Category:</b> <?= h($scheme['category']) ?></p>
        <p><b>Description:</b> <?= h($scheme['description']) ?></p>
        <p><b>Benefits:</b> <?= h($scheme['benefits']) ?></p>
        <p><b>Eligibility:</b> <?= h($scheme['eligibility']) ?></p>
        <p><b>Documents Required:</b> <?= h($scheme['documents']) ?></p>
        <p><b>Age Limit:</b> <?= (int) $scheme['min_age'] ?> - <?= (int) $scheme['max_age'] ?></p>
        <p><b>State:</b> <?= h($scheme['state']) ?></p>
        <button class="btn btn-primary mt-3" data-bs-toggle="modal" data-bs-target="#confirmModal">Apply Now</button>
    </div>

    <div class="card shadow p-4 mt-4">
        <h4>How to Apply</h4>
        <ol>
            <li>Register or login to the portal.</li>
            <li>Check eligibility criteria.</li>
            <li>Click on Apply Now.</li>
            <li>Confirm your application.</li>
            <li>Track status from the dashboard.</li>
        </ol>
    </div>

    <?php if ($error !== ''): ?>
    <div class="alert alert-warning mt-4"><?= h($error) ?></div>
    <?php endif; ?>

    <?php if ($success !== ''): ?>
    <div class="alert alert-success mt-4">
        <?= h($success) ?>
        <br><br>
        <a href="dashboard.php" class="btn btn-success btn-sm">Go to Dashboard</a>
    </div>
    <?php endif; ?>
</div>

<div class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Application</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to apply for this scheme?
            </div>
            <div class="modal-footer">
                <form method="post">
                    <button type="submit" class="btn btn-success">Yes, Apply</button>
                </form>
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
