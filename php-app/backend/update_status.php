<?php
declare(strict_types=1);

require_once __DIR__ . '/DBConnection.php';

require_admin();

$id = (int) ($_GET['id'] ?? 0);
$status = trim($_GET['status'] ?? '');

if ($id > 0 && in_array($status, ['Approved', 'Rejected'], true)) {
    $statement = $con->prepare('UPDATE applications SET status = ? WHERE id = ?');
    $statement->execute([$status, $id]);
}

redirect('admin_dashboard.php');
