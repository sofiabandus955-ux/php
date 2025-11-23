<?php
// index.php - форма опитування
?>
<!doctype html>
<html lang="uk">
<head>
  <meta charset="utf-8">
  <title>Анкета опитування</title>
  <style>body{font-family:Arial;max-width:700px;margin:20px auto;padding:10px} label{display:block;margin-top:10px}</style>
</head>
<body>
  <h1>Анкета опитування</h1>
  <form action="process.php" method="post">
    <label>Ім'я:
      <input type="text" name="name" required>
    </label>

    <label>Email:
      <input type="email" name="email" required>
    </label>

    <fieldset style="margin-top:10px">
      <legend>1) Як часто ви користуєтесь сервісом?</legend>
      <label><input type="radio" name="q1" value="Щодня" required> Щодня</label>
      <label><input type="radio" name="q1" value="Раз на тиждень"> Раз на тиждень</label>
      <label><input type="radio" name="q1" value="Рідше"> Рідше</label>
    </fieldset>

    <fieldset style="margin-top:10px">
      <legend>2) Що подобається? (можна кілька)</legend>
      <label><input type="checkbox" name="q2[]" value="Швидкість"> Швидкість</label>
      <label><input type="checkbox" name="q2[]" value="Інтерфейс"> Інтерфейс</label>
      <label><input type="checkbox" name="q2[]" value="Підтримка"> Підтримка</label>
    </fieldset>

    <label style="margin-top:10px">3) Що б покращили?
      <textarea name="q3" rows="3" cols="40"></textarea>
    </label>

    <p><button type="submit">Надіслати</button></p>
  </form>
</body>
</html>
