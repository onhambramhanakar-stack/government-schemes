<?php
declare(strict_types=1);

require __DIR__ . '/config/app.php';

require_admin();

$applicationId = (int) ($_GET['id'] ?? 0);
$status = trim($_GET['status'] ?? '');
$allowedStatuses = ['Approved', 'Rejected'];

if ($applicationId > 0 && in_array($status, $allowedStatuses, true)) {
    $statement = db()->prepare('UPDATE applications SET status = ? WHERE id = ?');
    $statement->execute([$status, $applicationId]);
}

redirect('admin_dashboard.php');
