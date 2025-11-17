<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Вхід</title>
</head>
<body>

<h2>Вхід в адмін-панель</h2>

<form action="login.php" method="POST">
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="password" name="password" placeholder="Пароль" required><br><br>
    <button type="submit">Увійти</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $dbPath = __DIR__ . "/db/admins.sqlite";
    $db = new SQLite3($dbPath);

    $email = $_POST["email"];
    $pass = $_POST["password"];

    $stmt = $db->prepare("SELECT * FROM admins WHERE email = :email");
    $stmt->bindValue(":email", $email);
    $result = $stmt->execute()->fetchArray(SQLITE3_ASSOC);

    if ($result && password_verify($pass, $result["password"])) {
        $_SESSION["admin"] = $result["email"];
        $_SESSION["super"] = $result["is_superadmin"];
        header("Location: admin.php");
        exit;
    } else {
        echo "<p style='color:red'>Невірний логін або пароль</p>";
    }
}
?>

</body>
</html>
