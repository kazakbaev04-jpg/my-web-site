<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>ПрокатВещей — Аренда снаряжения</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f4f6f9;
      margin: 0;
      padding: 20px;
    }
    .container {
      max-width: 700px;
      margin: 50px auto;
      text-align: center;
    }
    h1 {
      color: #2c3e50;
      margin-bottom: 20px;
    }
    .description {
      background: white;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      margin-bottom: 30px;
      line-height: 1.6;
    }
    .nav-buttons a {
      display: inline-block;
      margin: 10px;
      padding: 12px 24px;
      background-color: #3498db;
      color: white;
      text-decoration: none;
      border-radius: 6px;
      transition: background 0.3s;
    }
    .nav-buttons a:hover {
      background-color: #2980b9;
    }
    .manager-link {
      display: block;
      margin-top: 20px;
      color: #e74c3c;
      text-decoration: none;
      font-size: 14px;
    }
    .manager-link:hover {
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
  <h1>ПрокатВещей</h1>

  <div class="description">
    <p>Сервис для аренды спортивного инвентаря и туристического снаряжения.</p>
    <p>Перед использованием необходимо пройти регистрацию или войти в систему.</p>
  </div>

  <div class="nav-buttons">
    <a href="register.php">Регистрация</a>
    <a href="login.php">Вход</a>
  </div>

  <a href="manager.php" class="manager-link">Вход для менеджера</a>
</div>

</body>
</html>
