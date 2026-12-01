<?php
function greet($name) {
    return "Welcome, " . htmlspecialchars($name) . "!";
}

$name = $_POST["name"] ?? "";
$tools = ["Docker", "PHP", "Apache", "Git"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Docker App</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f8;
               max-width: 500px; margin: 40px auto; padding: 20px; }
        h1 { color: #2c3e50; }
        .box { background: #fff; padding: 15px; border-radius: 8px;
               margin-bottom: 15px; }
        button { padding: 8px 16px; background: #3498db; color: #fff;
                 border: none; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Hello from Docker!</h1>

    <div class="box">
        <p>Server time: <?= date("Y-m-d H:i:s") ?></p>
        <p>PHP version: <?= phpversion() ?></p>
    </div>

    <div class="box">
        <h3>Tools used in this project:</h3>
        <ul>
            <?php foreach ($tools as $tool): ?>
                <li><?= $tool ?></li>
            <?php endforeach; ?>
        </ul>
    </div>

    <div class="box">
        <form method="post">
            <input type="text" name="name" placeholder="Your name">
            <button type="submit">Say hi</button>
        </form>
        <?php if ($name !== ""): ?>
            <p><strong><?= greet($name) ?></strong></p>
        <?php endif; ?>
    </div>
</body>
</html>