/* ============================================================
   Методический сайт учителя информатики
   ПР №3: интерактивность на JavaScript
   (подключается перед </body> — ПР №3, шаг 0.2)
   ============================================================ */

// === ШАГ 2. Обработка формы ===
// В ПР №4 форму обрабатывает сервер (PHP), поэтому старый
// JS-обработчик с alert удалён (ПР №4, шаг 2.2): иначе он бы
// отменял отправку формы на сервер через event.preventDefault().

// === ШАГ 3. Переключатель светлой/тёмной темы ===

const themeButton = document.getElementById('themeToggle');
const body = document.body;

themeButton.addEventListener('click', function () {
  // Переключаем класс 'dark-theme' у body
  body.classList.toggle('dark-theme');

  // Меняем текст кнопки
  if (body.classList.contains('dark-theme')) {
    themeButton.textContent = 'Светлая тема';
  } else {
    themeButton.textContent = 'Темная тема';
  }
});

// === ШАГ 4. Динамическая дата последнего обновления ===

const updateDate = new Date();
const options = { year: 'numeric', month: 'long', day: 'numeric' };
const formattedDate = updateDate.toLocaleDateString('ru-RU', options);
document.getElementById('lastUpdate').textContent = formattedDate;

// === ШАГ 5. Логика интерактивного тренажёра «Цифровая безопасность» ===

// 1. База данных вопросов (массив объектов)
const questions = [
  { img: 'foto/foto-test/q1.jpg', correctAnswer: 'yes' },
  { img: 'foto/foto-test/q2.jpg', correctAnswer: 'no' },
  { img: 'foto/foto-test/q3.jpg', correctAnswer: 'no' },
  { img: 'foto/foto-test/q4.jpg', correctAnswer: 'yes' },
  { img: 'foto/foto-test/q5.jpg', correctAnswer: 'no' }
];

// 2. Переменные состояния
let currentQuestionIndex = 0;
let score = 0;

// 3. Получаем элементы со страницы
const quizImage = document.getElementById('quiz-image');
const btnStart = document.getElementById('btn-start');
const btnYes = document.getElementById('btn-yes');
const btnNo = document.getElementById('btn-no');
const btnNext = document.getElementById('btn-next');
const scoreDisplay = document.getElementById('score-display');

// 4. Функция запуска теста
btnStart.addEventListener('click', function () {
  btnStart.style.display = 'none'; // Прячем кнопку "Начать"
  quizImage.style.display = 'block'; // Показываем картинку
  loadQuestion(); // Загружаем первый вопрос
  btnYes.disabled = false; // Делаем кнопки активными
  btnNo.disabled = false;
});

// 5. Функция загрузки вопроса
function loadQuestion() {
  if (currentQuestionIndex < questions.length) {
    quizImage.src = questions[currentQuestionIndex].img;
  } else {
    // Если вопросы кончились
    quizImage.style.display = 'none';
    scoreDisplay.textContent = `Тест завершён! Ваш итоговый счёт: ${score} из ${questions.length}`;
    btnNext.style.display = 'none';
  }
}

// 6. Обработка ответа "ДА"
btnYes.addEventListener('click', function () {
  checkAnswer('yes');
});

// 7. Обработка ответа "НЕТ"
btnNo.addEventListener('click', function () {
  checkAnswer('no');
});

// 8. Главная функция проверки
function checkAnswer(userAnswer) {
  const correctAnswer = questions[currentQuestionIndex].correctAnswer;

  if (userAnswer === correctAnswer) {
    score++; // Присваиваем балл
    quizImage.src = 'foto/foto-test/verno.jpg';
  } else {
    quizImage.src = 'foto/foto-test/zhal.jpg';
  }

  scoreDisplay.textContent = `Баллы: ${score}`;

  // Блокируем кнопки ответа и активируем "Следующий"
  btnYes.disabled = true;
  btnNo.disabled = true;
  btnNext.disabled = false;
}

// 9. Переход к следующему вопросу
btnNext.addEventListener('click', function () {
  currentQuestionIndex++; // Увеличиваем счётчик
  loadQuestion(); // Загружаем новую картинку

  // Возвращаем кнопки в исходное состояние
  if (currentQuestionIndex < questions.length) {
    btnYes.disabled = false;
    btnNo.disabled = false;
    btnNext.disabled = true;
  }
});
