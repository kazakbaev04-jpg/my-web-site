<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = $_POST['login'];
    $password = $_POST['password'];
    $fio = $_POST['fio'];
    $phone = $_POST['phone'];
    $passport = $_POST['passport'];
    
    $sql = "INSERT INTO users (login, password, fio, phone, passport) 
            VALUES ('$login', '$password', '$fio', '$phone', '$passport')";

    if ($conn->query($sql)) {
        echo "<h2 style='color:green;'>✅ Регистрация успешна!</h2>";
        echo '<p><a href="login.php">Войти в систему</a></p>';
    } else {
        echo "<h2 style='color:red;'>❌ Ошибка: " . $conn->error . "</h2>";
        echo '<p><a href="register.php">Назад</a></p>';
    }
    $conn->close();
    exit;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Регистрация — ПрокатВещей</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f5f5f5;
      margin: 0;
      padding: 20px;
    }
    .container {
      max-width: 600px;
      margin: 40px auto;
      background: white;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      margin-bottom: 20px;
    }
    label {
      display: block;
      margin-top: 15px;
      font-weight: bold;
    }
    input[type="text"],
    input[type="password"],
    input[type="tel"] {
      width: 100%;
      padding: 10px;
      margin-top: 5px;
      border: 1px solid #ccc;
      border-radius: 4px;
      box-sizing: border-box;
    }
    button {
      width: 100%;
      padding: 12px;
      background-color: #4CAF50;
      color: white;
      border: none;
      border-radius: 4px;
      font-size: 16px;
      margin-top: 20px;
      cursor: pointer;
    }
    button:hover {
      background-color: #45a049;
    }
    .login-link {
      text-align: center;
      margin-top: 15px;
    }
    .login-link a {
      color: #007BFF;
      text-decoration: none;
    }
    .login-link a:hover {
      text-decoration: underline;
    }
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
  <h2>Регистрация</h2>
  <form action="register.php" method="post">
    <label for="login">Логин (латиница и цифры, мин. 6 символов):</label>
    <input type="text" id="login" name="login" required>

    <label for="password">Пароль (мин. 8 символов, цифра + заглавная буква):</label>
    <input type="password" id="password" name="password" required>

    <label for="fio">ФИО (кириллица и пробелы):</label>
    <input type="text" id="fio" name="fio" required>

    <label for="phone">Телефон:</label>
    <input type="tel" id="phone" name="phone" placeholder="+7(XXX)XXX-XX-XX" required>

    <label for="passport">Серия и номер паспорта (XXXX XXXXXX):</label>
    <input type="text" id="passport" name="passport" placeholder="1234 567890" required>

    <button type="submit">Зарегистрироваться</button>
  </form>

  <div class="login-link">
    <a href="login.php">Уже есть аккаунт? Войти</a>
  </div>
</div>

</body>
</html>