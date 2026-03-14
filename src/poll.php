<?php
include 'db.php';
$id = $_GET['id'];
if (isset($_POST['vote'])) {
    $pdo->prepare("UPDATE polls set votes = votes + 1 WHERE id = ?")->execute([$id]);
}
$poll = $pdo->prepare("SELECT * FROM polls WHERE id = ?");
$poll->execute([$id]);
$data = $poll->fetch();
?>
<h2><?= $data['title'] ?></h2>
<p>Голосов: <?= $data['votes'] ?></p>
<form method="post"><button name="vote">Голосовать</button></form>
<a href="index.php">Назад</a>
