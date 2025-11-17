<?php
session_start();
if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit;
}

$dbPath = __DIR__ . "/db/admins.sqlite";
$db = new SQLite3($dbPath);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Адмін-панель</title>
</head>
<body>

<h2>Адмін панель</h2>

<p>Ви увійшли як: <?php echo $_SESSION["admin"]; ?></p>

<h3>Повідомлення:</h3>

<?php
$res = $db->query("SELECT * FROM responses ORDER BY id DESC");
while ($r = $res->fetchArray(SQLITE3_ASSOC)) {
    echo "<div style='border:1px solid #aaa; padding:10px; margin:10px'>";
    echo "<b>" . $r["name"] . "</b> (" . $r["email"] . ")<br>";
    echo "<i>" . $r["message"] . "</i><br>";
    echo "<small>" . $r["created_at"] . "</small>";
    echo "</div>";
}
?>

<?php if ($_SESSION["super"] == 1): ?>
<h3>Керування адмінами</h3>

<form method="POST" action="admin.php">
    <input type="email" name="new_admin" placeholder="Email нового адміна" required>
    <button type="submit" name="add_admin">Додати</button>
</form>

<?php
if (isset($_POST["add_admin"])) {
    $email = $_POST["new_admin"];
    $password = password_hash("123456", PASSWORD_DEFAULT);

    $stmt = $db->prepare("INSERT INTO admins (email, password, is_superadmin) VALUES (:email, :pass, 0)");
    $stmt->bindValue(":email", $email);
    $stmt->bindValue(":pass", $password);
    $stmt->execute();

    echo "Адмін доданий!";
}
?>

<?php endif; ?>

</body>
</html>
