<?php
require 'connect.php';

$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    exit('Invalid ID');
}

$stmt = $pdo->prepare(
    'SELECT * FROM gym_member
     WHERE member_id = ?'
);

$stmt->bindValue(1, $id);
$stmt->execute();

$member = $stmt->fetch();

if (!$member) {
    exit('Not found');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $stmt = $pdo->prepare(
        'DELETE FROM gym_member
         WHERE member_id = ?'
    );

    $stmt->bindParam(1, $id);

    $stmt->execute();

    header('Location: index.php');
    exit;
}
?>

<link rel="stylesheet" href="style.css">

<h1>Delete Member</h1>

<p>
    Are you sure you want to delete
    <?= htmlspecialchars($member['member_name'] ?? '') ?>?
</p>

<form method="post">

    <button type="submit">Yes, delete</button>

</form>

<a href="index.php">Cancel</a>