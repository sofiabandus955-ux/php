<?php
session_start();

// Встановлюємо логін і пароль адміністратора
define('ADMIN_USER', 'admin');
define('ADMIN_PASS', '12345'); // змінити на свій пароль!

// Вихід
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin.php');
    exit;
}

// Перевірка логіну
if (!isset($_SESSION['admin_logged_in'])) {
    // якщо форма логіну відправлена
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $user = $_POST['username'] ?? '';
        $pass = $_POST['password'] ?? '';

        if ($user === ADMIN_USER && $pass === ADMIN_PASS) {
            $_SESSION['admin_logged_in'] = true;
        } else {
            $error = "Невірний логін або пароль";
        }
    }

    // Якщо ще не увійшли → показати форму
    if (!isset($_SESSION['admin_logged_in'])) {
        ?>
        <!doctype html>
        <html lang="uk">
        <head>
            <meta charset="utf-8">
            <title>Admin Login</title>
        </head>
        <body>
            <h1>Вхід адміністратора</h1>
            <?php if (!empty($error)) echo "<p style='color:red'>$error</p>"; ?>
            <form method="post">
                <label>Логін: <input type="text" name="username" required></label><br><br>
                <label>Пароль: <input type="password" name="password" required></label><br><br>
                <button type="submit">Увійти</button>
            </form>
        </body>
        </html>
        <?php
        exit;
    }
}

// Якщо адміністратор увійшов — показуємо всі відповіді
$surveyDir = __DIR__ . '/survey';
$files = glob($surveyDir . '/*.json');
?>
<!doctype html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <title>Admin Panel</title>
    <style>body{font-family:Arial; max-width:900px; margin:20px auto;} pre{background:#f4f4f4;padding:10px;border:1px solid #ccc;}</style>
</head>
<body>
    <h1>Адміністративна панель</h1>
    <p><a href="admin.php?logout=1">Вийти</a></p>
    <h2>Всі відповіді на анкету:</h2>
    <?php
    if (empty($files)) {
        echo "<p>Відповіді відсутні.</p>";
    } else {
        foreach ($files as $file) {
            $json = file_get_contents($file);
            $data = json_decode($json, true);
            echo "<h3>Файл: " . basename($file) . "</h3>";
            echo "<pre>" . htmlspecialchars(json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)) . "</pre>";
        }
    }
    ?>
</body>
</html>
