<?php
require 'connect.php';

$trainers = $pdo->query(
    'SELECT * FROM gym_trainer'
)->fetchAll();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (trim($_POST['member_name']) === '') {
        $error = "Please enter name";

    } elseif (trim($_POST['age']) === '' || $_POST['age'] < 0) {
        $error = "Enter age of 0 or more.";

    } elseif (trim($_POST['fee']) === '' || $_POST['fee'] < 0) {
        $error = "Enter valid fee.";

    } else {
        $stmt = $pdo->prepare(
            'INSERT INTO gym_member
            (member_name, age, fee, trainer_id)
            VALUES (?, ?, ?, ?)'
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

        $stmt->execute();

        header('Location: index.php');
        exit;
    }
}
?>

<link rel="stylesheet" href="style.css">

<h1>Add Member</h1>

<p><?= htmlspecialchars($error) ?></p>

<form method="post">

    <label>Member Name</label>
    <input type="text" name="member_name"
           value="<?= htmlspecialchars($_POST['member_name'] ?? '') ?>">

    <label>Age</label>
    <input type="number" name="age"
           value="<?= htmlspecialchars($_POST['age'] ?? '') ?>">

    <label>Fee</label>
    <input type="number" name="fee" step="any"
           value="<?= htmlspecialchars($_POST['fee'] ?? '') ?>">

    <label>Trainer</label>

    <select name="trainer_id">

        <option value="">No Trainer</option>

        <?php foreach($trainers as $trainer): ?>

            <option value="<?= $trainer['trainer_id'] ?>">
                <?= htmlspecialchars($trainer['trainer_name']) ?>
            </option>

        <?php endforeach; ?>

    </select>

    <button type="submit">Save</button>

</form>

<a href="index.php">Back</a>