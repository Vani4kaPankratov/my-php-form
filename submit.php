<?php
$dbPath = __DIR__ . "/db/admins.sqlite";
$db = new SQLite3($dbPath);

// створити таблицю, якщо нема
$db->exec("
    CREATE TABLE IF NOT EXISTS responses (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT,
        email TEXT,
        message TEXT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    );
");

$name = $_POST["name"];
$email = $_POST["email"];
$msg = $_POST["msg"];

$stmt = $db->prepare("INSERT INTO responses (name, email, message) VALUES (:name, :email, :msg)");
$stmt->bindValue(":name", $name);
$stmt->bindValue(":email", $email);
$stmt->bindValue(":msg", $msg);
$stmt->execute();

echo "Дякую! Ваше повідомлення отримано.";
?>
