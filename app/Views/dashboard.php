<?php
declare(strict_types=1);
/** @var array $user */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .dashboard-container {
            background: #fff;
            padding: 2.5rem 2rem;
            border-radius: 0.5rem;
            box-shadow: 0 0.25rem 1rem rgba(0,0,0,0.07), 0 0.0625rem 0.3125rem rgba(0,0,0,0.03);
            max-width: 410px;
            width: 100%;
        }
    </style>
</head>
<body>
<div class="dashboard-container text-center">
    <h2 class="mb-4">Welcome, <?= htmlspecialchars($user['firstName']) ?>!</h2>
    <p>
        <strong>Name:</strong> <?= htmlspecialchars($user['firstName']) . ' ' . htmlspecialchars($user['lastName']) ?><br>
        <strong>Email:</strong> <?= htmlspecialchars($user['email']) ?><br>
        <strong>Mobile:</strong> <?= htmlspecialchars($user['mobile']) ?>
    </p>

    <a href="/logout" class="btn btn-outline-secondary mt-3">Logout</a>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>