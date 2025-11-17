<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Форма</title>
</head>
<body>
    <h2>Заповніть форму</h2>

    <form action="submit.php" method="POST">
        <input type="text" name="name" placeholder="Ваше імʼя" required><br><br>
        <input type="email" name="email" placeholder="Ваш email" required><br><br>
        <textarea name="msg" placeholder="Повідомлення" required></textarea><br><br>

        <button type="submit">Надіслати</button>
    </form>

    <br>
    <a href="login.php">Адмін-панель</a>
</body>
</html>
