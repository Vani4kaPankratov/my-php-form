<?php
$dbPath = __DIR__ . "/db/admins.sqlite";

if (!file_exists($dbPath)) {
    $db = new SQLite3($dbPath);

    $db->exec("
        CREATE TABLE admins (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            email TEXT UNIQUE NOT NULL,
            password TEXT NOT NULL,
            is_superadmin INTEGER NOT NULL DEFAULT 0
        );
    ");

    // супер-адмін (твій логін)
    $email = "pankratovvana892@gmail.com";
    $password = password_hash("pankratov11", PASSWORD_DEFAULT);

    $stmt = $db->prepare("INSERT INTO admins (email, password, is_superadmin) VALUES (:email, :password, 1)");
    $stmt->bindValue(":email", $email);
    $stmt->bindValue(":password", $password);
    $stmt->execute();

    echo "База створена, супер-адмін доданий!";
} else {
    echo "База вже існує.";
}
?>
