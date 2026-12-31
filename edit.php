<?php
require 'connect.php';

$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    exit('Invalid ID');
}

$trainers = $pdo->query(
    'SELECT * FROM gym_trainer'
)->fetchAll();

$stmt = $pdo->prepare(
    'SELECT * FROM gym_member
     WHERE member_id = ?'
);

$stmt->bindValue(1, $id);
$stmt->execute();

$member = $stmt->fetch();

$error = '';

if (!$member) {
    exit('Not found');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (trim($_POST['member_name']) === '') {
        $error = "Please enter name";

    } elseif (trim($_POST['age']) === '' || $_POST['age'] < 0) {
        $error = "Enter age of 0 or more.";

    } elseif (trim($_POST['fee']) === '' || $_POST['fee'] < 0) {
        $error = "Enter valid fee.";

    } else {

        $stmt = $pdo->prepare(
            'UPDATE gym_member
             SET member_name = ?,
                 age = ?,
                 fee = ?,
                 trainer_id = ?
             WHERE member_id = ?'
        );

        $stmt->bindValue(1, $_POST['member_name']);
        $stmt->bindValue(2, $_POST['age']);
        $stmt->bindValue(3, $_POST['fee']);

        $stmt->bindValue(
            4,
            $_POST['trainer_id'] === ''
                ? null
                : $_POST['trainer_id']
        );

        $stmt->bindValue(5, $id);

        $stmt->execute();

        header('Location: index.php');
        exit;
    }
}
?>

<link rel="stylesheet" href="style.css">

<h1>Edit Member</h1>

<p><?= htmlspecialchars($error) ?></p>

<form method="post">

    <label>Member Name</label>

    <input type="text"
           name="member_name"
           value="<?= htmlspecialchars($member['member_name']) ?>">

    <label>Age</label>

    <input type="number"
           name="age"
           value="<?= htmlspecialchars($member['age']) ?>">

    <label>Fee</label>

    <input type="number"
           name="fee"
           step="any"
           value="<?= htmlspecialchars($member['fee']) ?>">

    <label>Trainer</label>

    <select name="trainer_id">

        <option value=""
            <?= $member['trainer_id'] === null
                ? 'selected'
                : '' ?>>
            No Trainer
        </option>

        <?php foreach($trainers as $trainer): ?>

            <option value="<?= $trainer['trainer_id'] ?>"
                <?= $trainer['trainer_id'] == $member['trainer_id']
                    ? 'selected'
                    : '' ?>>

                <?= htmlspecialchars($trainer['trainer_name']) ?>

            </option>

        <?php endforeach; ?>

    </select>

    <button type="submit">Save</button>

</form>

<a href="index.php">Back</a>