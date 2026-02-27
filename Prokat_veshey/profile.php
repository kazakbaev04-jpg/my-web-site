<?php
require_once 'db.php';
$user_id = 4;

$sql = "SELECT * FROM orders WHERE user_id = $user_id ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Личный кабинет — ПрокатВещей</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f9f9f9;
      margin: 0;
      padding: 20px;
    }
    .container {
      max-width: 800px;
      margin: 30px auto;
      background: white;
      padding: 25px;
      border-radius: 8px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #333;
    }
    .order {
      border: 1px solid #ddd;
      border-radius: 6px;
      padding: 15px;
      margin-bottom: 20px;
      background-color: #fafafa;
    }
    .status-new { color: #d35400; font-weight: bold; }
    .status-confirmed { color: #3498db; font-weight: bold; }
    .status-issued { color: #f39c12; font-weight: bold; }
    .status-completed { color: #27ae60; font-weight: bold; }

    .logout-link {
      display: block;
      text-align: center;
      margin-top: 20px;
      color: #e74c3c;
      text-decoration: none;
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
  <h2>Личный кабинет</h2>

  <?php if ($result && $result->num_rows > 0): ?>
    <?php while ($order = $result->fetch_assoc()): ?>
      <div class="order">
        <h3><?= htmlspecialchars($order['product_name']) ?></h3>
        <p><strong>Период аренды:</strong> 
           <?= date('d.m.Y', strtotime($order['start_date'])) ?> – 
           <?= date('d.m.Y', strtotime($order['end_date'])) ?>
        </p>
        <p><strong>Пункт выдачи:</strong> <?= htmlspecialchars($order['pickup_point']) ?></p>
        <p><strong>Статус:</strong> 
          <span class="
            <?php
              switch ($order['status']) {
                case 'Новый': echo 'status-new'; break;
                case 'Подтверждён': echo 'status-confirmed'; break;
                case 'Выдан': echo 'status-issued'; break;
                case 'Завершён': echo 'status-completed'; break;
                default: echo 'status-new';
              }
            ?>
          ">
            <?= htmlspecialchars($order['status']) ?>
          </span>
        </p>
        <?php if ($order['final_cost']): ?>
          <p><strong>Итоговая стоимость:</strong> <?= number_format($order['final_cost'], 2, ',', ' ') ?> ₽</p>
        <?php endif; ?>
      </div>
    <?php endwhile; ?>
  <?php else: ?>
    <p style="text-align:center; color:#777;">У вас пока нет заказов.</p>
  <?php endif; ?>

  <a href="login.php" class="logout-link">Выйти из аккаунта</a>
</div>

</body>
</html>