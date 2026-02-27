<?php
require_once 'db.php';

$mock_user_id = 6;
$product_name = $_GET['product'] ?? 'Палатка Trek 3';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $pickup_point = $_POST['pickup_point'];

    $sql = "INSERT INTO orders (user_id, product_name, start_date, end_date, pickup_point)
            VALUES ($mock_user_id, '$product_name', '$start_date', '$end_date', '$pickup_point')";

    if ($conn->query($sql)) {
        echo "<h2 style='color:green; text-align:center;'>✅ Заказ успешно оформлен!</h2>";
        echo '<p style="text-align:center;"><a href="profile.php">Перейти в личный кабинет</a></p>';
        $conn->close();
        exit;
    } else {
        echo "<h2 style='color:red; text-align:center;'>❌ Ошибка: " . $conn->error . "</h2>";
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Оформление заказа — ПрокатВещей</title>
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
      margin-bottom: 25px;
      color: #333;
    }
    .product-info {
      background-color: #e8f4f8;
      padding: 12px;
      border-radius: 6px;
      margin-bottom: 20px;
      font-weight: bold;
      text-align: center;
    }
    label {
      display: block;
      margin-top: 15px;
      font-weight: bold;
    }
    input[type="date"],
    select {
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
      background-color: #2980b9;
      color: white;
      border: none;
      border-radius: 4px;
      font-size: 16px;
      margin-top: 25px;
      cursor: pointer;
    }
    button:hover {
      background-color: #1c6ea4;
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
  <h2>Оформление заказа</h2>

  <div class="product-info">
    Выбранный товар: <strong><?= htmlspecialchars($product_name) ?></strong>
  </div>

  <form method="post">
    <label for="start_date">Дата начала аренды:</label>
    <input type="date" id="start_date" name="start_date" required>

    <label for="end_date">Дата окончания аренды:</label>
    <input type="date" id="end_date" name="end_date" required>

    <label for="pickup_point">Пункт выдачи:</label>
    <select id="pickup_point" name="pickup_point" required>
      <option value="">— Выберите пункт —</option>
      <option value="Центральный склад">Центральный склад</option>
      <option value="Филиал Северный">Филиал Северный</option>
      <option value="Филиал Южный">Филиал Южный</option>
    </select>

    <button type="submit">Подтвердить заказ</button>
  </form>
</div>

</body>
</html>