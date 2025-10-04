<?php
require 'config/db.php';
if (!isset($_GET['id'])) header('Location: index.php');
$id = (int)$_GET['id'];

$del = $pdo->prepare("DELETE FROM users WHERE id = ?");
$del->execute([$id]);

header('Location: index.php?msg=' . urlencode('User deleted'));
exit;
