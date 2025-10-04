<?php
require 'config/db.php';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $city  = trim($_POST['city']);

    if (!$name || !$email) $errors[] = 'Name and Email are required.';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email address.';

    if (empty($errors)) {
        // check duplicate email
        $s = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $s->execute([$email]);
        if ($s->fetch()) {
            $errors[] = 'Email already exists.';
        } else {
            $ins = $pdo->prepare("INSERT INTO users (name, email, phone, city) VALUES (?, ?, ?, ?)");
            $ins->execute([$name, $email, $phone, $city]);
            header('Location: index.php?msg=' . urlencode('User added successfully'));
            exit;
        }
    }
}
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Add User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container py-4">
        <h3>Add User</h3>
        <?php foreach ($errors as $e): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($e) ?></div>
        <?php endforeach; ?>

        <form method="post" class="card p-3 shadow-sm" style="max-width:600px;">
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input name="name" class="form-control" value="<?= isset($name) ? htmlspecialchars($name) : '' ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input name="email" class="form-control" value="<?= isset($email) ? htmlspecialchars($email) : '' ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Phone</label>
                <input name="phone" class="form-control" value="<?= isset($phone) ? htmlspecialchars($phone) : '' ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">City</label>
                <input name="city" class="form-control" value="<?= isset($city) ? htmlspecialchars($city) : '' ?>">
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-primary">Save</button>
                <a class="btn btn-secondary" href="index.php">Back</a>
            </div>
        </form>
    </div>
</body>

</html>