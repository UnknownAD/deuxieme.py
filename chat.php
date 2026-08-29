<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Chat</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<form action='/chat/chat.php' method='POST'>
    <input name='msg' placeholder="your message goes here">
    <button type="submit">send</button>
</form>

<?php
ini_set('display_errors', 1);
header('Set-Cookie:uid=djsdoj;Expires=Never;Path=/'); 
$pdo = new PDO('pgsql:host=localhost;dbname=postgres', 'postgres', '1709');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Insert new message, if one was submitted
if (!empty($_POST['msg'])) {
    $msg = $_POST['msg'];
    $id  = uniqid('1', false);

    $stmt = "INSERT INTO chat (message) VALUES ('$msg')";
    $pdo->exec($stmt) ; 
}

// Fetch messages in the order they were sent
$stmt = $pdo->prepare("SELECT * FROM chat ORDER BY id ASC");
$stmt->execute();
$rows = $stmt->fetchAll();

?>

<div class="messages">
    <?php if (empty($rows)): ?>
        <p class="messages-empty">No messages yet. Say hello!</p>
    <?php else: ?>
        <?php foreach ($rows as $row): ?>
            <div class="message-row">
                <span class="bubble"><?= $row["message"] ?></span>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

</body>
</html>
