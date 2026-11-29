<?php
/* ============================================================
   ПР №4, шаг 2.1. Серверный блок.
   Обязан стоять до ЛЮБОГО вывода: header() не работает,
   если страница уже начала отправляться браузеру.
   ============================================================ */
session_start();

// Режим учителя: проверка пароля (ПР №4, этап 5)
$isAdmin = false;
if (isset($_POST['admin_password']) && $_POST['admin_password'] === 'sid-urok-2026') {
    $_SESSION['is_admin'] = true;
}
if (isset($_GET['exit_admin'])) {
    unset($_SESSION['is_admin']);
}
if (!empty($_SESSION['is_admin'])) {
    $isAdmin = true;
}

// Часовой пояс, иначе дата заявки будет отставать от московской
date_default_timezone_set('Europe/Moscow');

include 'Message.php';

// Обработка формы (выполняется до вывода страницы)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['admin_password'])) {
    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $text  = trim($_POST['msg'] ?? '');

    // Задание со звёздочкой №1: проверка email (filter_var)
    // Некорректный адрес сохраняем с пометкой, а не отклоняем заявку
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $email = 'не указан (некорректный адрес)';
    }

    // Задание со звёздочкой №2: фильтр нецензурных слов
    $badWords = ['дурак', 'идиот'];
    $text = str_ireplace($badWords, '***', $text);

    // && — логическое «И»: заявка сохранится, только если заполнены и имя, и сообщение
    if ($name !== '' && $text !== '') {
        $msg = new Message($name, $email, $text);
        $msg->save();
        // Паттерн Post/Redirect/Get: после редиректа F5 не плодит дубли заявок
        header('Location: index.php?sent=1');
        exit;
    }
}
?>
<?php include 'header.php'; ?>

  <!-- Основное содержимое страницы -->
  <main>

    <!-- Плашка успеха появляется, только когда в адресе есть метка ?sent=1 (ПР №4, шаг 2.3) -->
    <?php if (isset($_GET['sent'])): ?>
      <p class="success">Спасибо! Ваша заявка принята. Мы свяжемся с вами в ближайшее время.</p>
    <?php endif; ?>

    <h2 id="about">О курсе</h2>
    <p>Курс рассчитан на учащихся 8–11 классов.</p>

    <h3>Что мы будем изучать:</h3>
    <ul>
      <li>Основы алгоритмизации</li>
      <li>Язык программирования Python</li>
      <li>Работа с базами данных</li>
    </ul>

    <h3>План занятий:</h3>
    <ol>
      <li>Вводный инструктаж</li>
      <li>Настройка среды разработки</li>
      <li>Первая программа</li>
    </ol>

    <h2 id="schedule">Расписание</h2>
    <table>
      <tr>
        <th>День</th>
        <th>Время</th>
        <th>Тема</th>
      </tr>
      <tr>
        <td>Понедельник</td>
        <td>15:00</td>
        <td>Python</td>
      </tr>
      <tr>
        <td>Среда</td>
        <td>15:00</td>
        <td>Алгоритмы</td>
      </tr>
    </table>

    <h2 id="media">Медиа-материалы</h2>

    <!-- Браузер пойдёт в папку foto и найдёт там photo.jpg (относительный путь) -->
    <img src="foto/photo.jpg" alt="Учитель за компьютером" width="400">

    <p>Видео-инструкция по настройке среды:</p>

    <!-- Браузер пойдёт в папку video и найдёт там video.mp4 -->
    <video width="400" controls>
      <source src="video/video.mp4" type="video/mp4">
      Ваш браузер не поддерживает видео.
    </video>

    <!-- Интерактивный тренажёр «Цифровая безопасность» (ПР №3, шаг 5.2) -->
    <section id="trainer">
      <h2>Интерактивный тренажёр «Цифровая безопасность»</h2>
      <p>Оцените ситуацию на картинке: <strong>безопасно ли так поступать?</strong></p>
      <div id="trainer-container">
        <!-- Область для картинок. В src сразу стоит первая картинка (а не пустая строка):
             W3C-валидатор считает пустой src ошибкой, а картинка всё равно скрыта до «НАЧАТЬ» -->
        <img id="quiz-image" src="foto/foto-test/q1.jpg" alt="Тренажер" style="max-width:400px;display:none;">

        <!-- Кнопки управления -->
        <div class="trainer-buttons">
          <button id="btn-start" type="button">НАЧАТЬ</button>
          <button id="btn-yes" type="button" disabled>ДА</button>
          <button id="btn-no" type="button" disabled>НЕТ</button>
          <button id="btn-next" type="button" disabled>СЛЕДУЮЩИЙ</button>
        </div>

        <!-- Счётчик баллов -->
        <p id="score-display" style="font-weight:bold;font-size:18px;margin-top:15px;">Баллы: 0</p>
      </div>
    </section>

    <!-- Запись на открытый урок: счётчик мест + журнал учителя (ПР №4, этап 4) -->
    <section id="lesson">
      <h2>Запись на открытый урок</h2>

      <?php if ($isAdmin): ?>
        <!-- Ветка 1: журнал учителя (виден только после ввода пароля) -->
        <p><strong>Режим учителя:</strong> всего заявок — <?php echo count(Message::getAll()); ?>.</p>
        <?php foreach (array_reverse(Message::getAll()) as $msg): ?>
          <div class="review">
            <strong><?php echo htmlspecialchars($msg['name']); ?></strong>
            (<?php echo htmlspecialchars($msg['date']); ?>)<br>
            <?php echo htmlspecialchars($msg['email']); ?><br>
            <?php echo htmlspecialchars($msg['text']); ?>
          </div>
        <?php endforeach; ?>
        <p><a href="index.php?exit_admin=1">Выйти из режима учителя</a></p>

      <?php elseif (isset($_GET['admin'])): ?>
        <!-- Ветка 2: форма пароля. Без пароля видна только она, но не журнал -->
        <form method="post" action="index.php?admin=1">
          <p><label>Пароль учителя:<br>
          <input type="password" name="admin_password"></label></p>
          <p><button type="submit">Войти</button></p>
        </form>

      <?php else: ?>
        <!-- Ветка 3: публичная. Только счётчик — имена и почты это персональные данные -->
        <p class="seats">Мест на открытый урок: <strong><?php echo Message::freeSeats(); ?></strong> из 15.
        Заявок подано: <?php echo count(Message::getAll()); ?>.</p>
        <p>Оставьте заявку в форме ниже — и я свяжусь с вами. Список заявок видит только учитель.</p>
      <?php endif; ?>
    </section>

    <h2 id="contacts">Связаться со мной</h2>
    <!-- Теперь форма реально отправляется на сервер методом POST (ПР №4, шаг 2.2).
         Имена полей (name, email, msg) совпадают с тем, что читает PHP ($_POST['name'] и т.д.) -->
    <form method="post" action="index.php">
      <label for="name">Ваше имя:</label><br>
      <input type="text" id="name" name="name" required><br><br>
      <label for="email">Email:</label><br>
      <input type="email" id="email" name="email"><br><br>
      <label for="msg">Сообщение:</label><br>
      <textarea id="msg" name="msg" rows="4"></textarea><br><br>
      <button type="submit">Отправить</button>
    </form>

  </main>

<?php include 'footer.php'; ?>
