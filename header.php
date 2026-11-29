<!DOCTYPE html>
<!-- Шапка сайта вынесена в отдельный файл и подключается через include (ПР №4, шаг 1.1) -->
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <!-- viewport нужен, чтобы адаптивная верстка (ПР №2, шаг 8) работала на телефоне -->
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Мой методический сайт</title>
  <!-- Подключение внешней таблицы стилей (ПР №2, шаг 0.2) -->
  <link rel="stylesheet" href="style.css">
  <!-- Подключение шрифтов Rubik и PT Sans с Google Fonts (ПР №2, шаг 9.1) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=PT+Sans:wght@400;700&family=Rubik:wght@500;600;700&display=swap" rel="stylesheet">
</head>

<body>

  <!-- Шапка сайта: навигация и главный заголовок (ПР №1, шаг 7) -->
  <header>
    <nav>
      <a href="#about">О курсе</a>
      <a href="#schedule">Расписание</a>
      <a href="#media">Медиа</a>
      <a href="#trainer">Тренажёр</a>
      <a href="#lesson">Открытый урок</a>
      <a href="#contacts">Контакты</a>
      <a href="https://inf.sdamgia.ru/" target="_blank">Решу ЕГЭ (внешняя ссылка)</a>
    </nav>
    <!-- Кнопка переключения темы (ПР №3, шаг 3.1) -->
    <button id="themeToggle" type="button">Темная тема</button>
    <h1>Добро пожаловать на сайт учителя информатики</h1>
    <p>Здесь вы найдёте материалы для подготовки к урокам и олимпиадам.</p>
  </header>
