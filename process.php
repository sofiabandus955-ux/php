<?php
// process.php - обробляє POST і зберігає відповіді у survey/*.json

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "Запит має бути методом POST.";
    exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$q1 = $_POST['q1'] ?? '';
$q2 = $_POST['q2'] ?? [];
$q3 = trim($_POST['q3'] ?? '');

function h($s){ return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

$dt = new DateTime('now', new DateTimeZone('Europe/Kyiv'));
$display = $dt->format('d.m.Y H:i:s');
$filests = $dt->format('Ymd_His');

$data = [
    'name' => $name,
    'email' => $email,
    'datetime' => $dt->format(DateTime::ATOM),
    'answers' => [
        'q1' => $q1,
        'q2' => $q2,
        'q3' => $q3
    ]
];

$dir = __DIR__ . '/survey';
if (!is_dir($dir)) {
    mkdir($dir, 0755, true);
}

$filename = $dir . '/response_' . $filests . '.json';
file_put_contents($filename, json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
?>
<!doctype html>
<html lang="uk">
<head><meta charset="utf-8"><title>Дякуємо</title></head>
<body>
  <h1>Дякуємо, <?php echo h($name); ?>!</h1>
  <p>Час заповнення: <strong><?php echo h($display); ?></strong></p>
  <p>Відповіді збережено у файлі: <strong><?php echo basename($filename); ?></strong></p>
  <p><a href="index.php">Повернутися до форми</a></p>
</body>
</html>
