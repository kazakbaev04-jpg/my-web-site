<?php
require_once 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = $_POST['login'];
    $password = $_POST['password'];
    $sql = "SELECT * FROM users WHERE login = '$login' AND password = '$password'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        echo "<h2>Привет, " . htmlspecialchars($user['fio']) . "!</h2>";
        echo '<p><a href="profile.php">Перейти в личный кабинет</a></p>';
        echo '<p><a href="order.php">Оформить заказ</a></p>';
        $conn->close();
        exit;
    } else {
        $error = "Неверный логин или пароль";
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Вход — ПрокатВещей</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 20px; }
    .container { max-width: 500px; margin: 60px auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
    h2 { text-align: center; margin-bottom: 20px; }
    label { display: block; margin-top: 15px; font-weight: bold; }
    input { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
    button { width: 100%; padding: 12px; background: #007BFF; color: white; border: none; border-radius: 4px; font-size: 16px; margin-top: 20px; cursor: pointer; }
    .register-link { text-align: center; margin-top: 15px; }
    .register-link a { color: #28a745; text-decoration: none; }
    .error { color: red; text-align: center; margin-bottom: 15px; }
  </style>
</head>
<body>
    <div class="header">
  <div class="header-container">
    <strong>ПрокатВещей</strong>
    <div class="header-links">
      <a href="index.php">Главная</a>
      <a href="register.php">Регистрация</a>
      <a href="login.php">Вход</a>
      <a href="order.php">Оформить заказ</a>
      <a href="profile.php">Личный кабинет</a>
      <a href="manager.php" style="color: #e74c3c;">Менеджер</a>
    </div>
  </div>
</div>

<style>
.header {
  background-color: #2c3e50;
  color: white;
  padding: 10px 0;
  box-shadow: 0 2px 6px rgba(0,0,0,0.2);
}
.header-container {
  max-width: 900px;
  margin: 0 auto;
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 0 20px;
  font-size: 18px;
}
.header-links a {
  color: #ecf0f1;
  text-decoration: none;
  margin-left: 15px;
  font-size: 14px;
}
.header-links a:hover {
  text-decoration: underline;
}
</style>

<div class="container">
  <h2>Вход в систему</h2>

  <?php if ($error): ?>
    <div class="error"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="post">
    <label>Логин:</label>
    <input type="text" name="login" required>

    <label>Пароль:</label>
    <input type="password" name="password" required>

    <button type="submit">Войти</button>
  </form>

  <div class="register-link">
    <a href="register.php">Нет аккаунта? Зарегистрируйтесь</a>
  </div>
</div>

</body>
</html>