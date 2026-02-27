<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Панель менеджера — ПрокатВещей</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f0f2f5;
      margin: 0;
      padding: 20px;
    }
    .container {
      max-width: 900px;
      margin: 30px auto;
      background: white;
      padding: 25px;
      border-radius: 8px;
      box-shadow: 0 2px 12px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #2c3e50;
    }
    .order {
      border: 1px solid #ddd;
      border-radius: 6px;
      padding: 16px;
      margin-bottom: 20px;
      background-color: #fafafa;
    }
    .order h3 {
      margin-top: 0;
      color: #2980b9;
    }
    .order p {
      margin: 6px 0;
    }
    label {
      display: block;
      margin-top: 10px;
      font-weight: bold;
      font-size: 14px;
    }
    select, input[type="number"] {
      width: 100%;
      padding: 8px;
      border: 1px solid #ccc;
      border-radius: 4px;
      box-sizing: border-box;
    }
    .actions {
      margin-top: 12px;
      text-align: right;
    }
    .actions button {
      padding: 8px 16px;
      background-color: #3498db;
      color: white;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }
    .actions button:hover {
      background-color: #2980b9;
    }
    .status-new { color: #d35400; }
    .status-confirmed { color: #3498db; }
    .status-issued { color: #f39c12; }
    .status-completed { color: #27ae60; }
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
  <h2>Панель менеджера</h2>
  <div class="order">
    <h3>Горные лыжи Salomon QST 92</h3>
    <p><strong>Пользователь:</strong> Иванов А.С.</p>
    <p><strong>Период:</strong> 10.02.2026 – 15.02.2026</p>
    <p><strong>Пункт выдачи:</strong> Филиал Северный</p>
    <p><strong>Текущий статус:</strong> <span class="status-new">Новый</span></p>

    <label for="status1">Изменить статус:</label>
    <select id="status1" name="status">
      <option value="new">Новый</option>
      <option value="confirmed" selected>Подтверждён</option>
      <option value="issued">Выдан</option>
      <option value="completed">Завершён</option>
    </select>

    <label for="cost1">Итоговая стоимость (₽):</label>
    <input type="number" id="cost1" name="final_cost" placeholder="Введите сумму" value="3200">

    <div class="actions">
      <button type="submit">Сохранить изменения</button>
    </div>
  </div>
  <div class="order">
    <h3>Палатка Trek 3</h3>
    <p><strong>Пользователь:</strong> Петрова Е.В.</p>
    <p><strong>Период:</strong> 05.03.2026 – 08.03.2026</p>
    <p><strong>Пункт выдачи:</strong> Центральный склад</p>
    <p><strong>Текущий статус:</strong> <span class="status-new">Новый</span></p>

    <label for="status2">Изменить статус:</label>
    <select id="status2" name="status">
      <option value="new" selected>Новый</option>
      <option value="confirmed">Подтверждён</option>
      <option value="issued">Выдан</option>
      <option value="completed">Завершён</option>
    </select>

    <label for="cost2">Итоговая стоимость (₽):</label>
    <input type="number" id="cost2" name="final_cost" placeholder="Введите сумму">

    <div class="actions">
      <button type="submit">Сохранить изменения</button>
    </div>
  </div>

  <!-- Пример заказа 3 -->
  <div class="order">
    <h3>Велосипед Merida Big.Seven</h3>
    <p><strong>Пользователь:</strong> Сидоров К.М.</p>
    <p><strong>Период:</strong> 20.01.2026 – 22.01.2026</p>
    <p><strong>Пункт выдачи:</strong> Филиал Южный</p>
    <p><strong>Текущий статус:</strong> <span class="status-issued">Выдан</span></p>

    <label for="status3">Изменить статус:</label>
    <select id="status3" name="status">
      <option value="new">Новый</option>
      <option value="confirmed">Подтверждён</option>
      <option value="issued" selected>Выдан</option>
      <option value="completed">Завершён</option>
    </select>

    <label for="cost3">Итоговая стоимость (₽):</label>
    <input type="number" id="cost3" name="final_cost" placeholder="Введите сумму" value="1500">

    <div class="actions">
      <button type="submit">Сохранить изменения</button>
    </div>
  </div>
</div>

</body>
</html>