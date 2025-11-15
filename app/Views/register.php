<?php
declare(strict_types=1);
/** @var string $error */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Register</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <style>
        body {
            background: #f8f9fa;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .form-container {
            background: #fff;
            padding: 2.5rem 2rem;
            border-radius: 0.5rem;
            box-shadow: 0 0.25rem 1rem rgba(0,0,0,0.07), 0 0.0625rem 0.3125rem rgba(0,0,0,0.03);
            width: 100%;
            max-width: 380px;
        }
    </style>
</head>
<body>
<div class="form-container">
    <h2 class="text-center mb-4">Register</h2>
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="post">
        <div class="mb-3">
            <label for="first_name" class="form-label">First Name</label>
            <input id="first_name" name="first_name" placeholder="First Name" required type="text" autocomplete="given-name" class="form-control">
        </div>
        <div class="mb-3">
            <label for="last_name" class="form-label">Last Name</label>
            <input id="last_name" name="last_name" placeholder="Last Name" required type="text" autocomplete="family-name" class="form-control">
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">E-mail</label>
            <input id="email" name="email" placeholder="E-mail" required type="email" autocomplete="email" class="form-control">
        </div>
        <div class="mb-3">
            <label for="mobile" class="form-label">Mobile Phone</label>
            <input id="mobile" name="mobile" placeholder="Mobile Phone" required type="text" autocomplete="tel" class="form-control">
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input id="password" name="password" placeholder="Password" required type="password" autocomplete="new-password" class="form-control">
        </div>
        <button class="btn btn-primary w-100" type="submit">Register</button>
    </form>
    <div class="mt-3 text-center">
        <a href="/login" class="link-primary">Login</a>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>