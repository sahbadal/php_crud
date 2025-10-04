<?php
require 'config/db.php';
if (!isset($_GET['id'])) header('Location: index.php');
$id = (int)$_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch();
if (!$user) header('Location: index.php?msg=' . urlencode('User not found'));

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $city  = trim($_POST['city']);

    if (!$name || !$email) $errors[] = 'Name and Email are required.';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email address.';

    if (empty($errors)) {
        // check duplicate email (exclude current)
        $s = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $s->execute([$email, $id]);
        if ($s->fetch()) {
            $errors[] = 'Email already used by another user.';
        } else {
            $u = $pdo->prepare("UPDATE users SET name = ?, email = ?, phone = ?, city = ? WHERE id = ?");
            $u->execute([$name, $email, $phone, $city, $id]);
            header('Location: index.php?msg=' . urlencode('User updated successfully'));
            exit;
        }
    }
} else {
    // prefill form values
    $name = $user['name'];
    $email = $user['email'];
    $phone = $user['phone'];
    $city = $user['city'];
}
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Edit User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container py-4">
        <h3>Edit User</h3>
        <?php foreach ($errors as $e): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($e) ?></div>
        <?php endforeach; ?>

        <form method="post" class="card p-3 shadow-sm" style="max-width:600px;">
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input name="name" class="form-control" value="<?= htmlspecialchars($name) ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input name="email" class="form-control" value="<?= htmlspecialchars($email) ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Phone</label>
                <input name="phone" class="form-control" value="<?= htmlspecialchars($phone) ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">City</label>
                <input name="city" class="form-control" value="<?= htmlspecialchars($city) ?>">
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-success">Update</button>
                <a class="btn btn-secondary" href="index.php">Back</a>
            </div>
        </form>
    </div>
</body>

</html>