<?php
/* ============================================================
   ПР №4, этап 3. Класс Message — «чертёж» заявки.
   Объект — конкретная заявка, созданная по этому чертежу.
   ============================================================ */

class Message
{
    public $name;
    public $email;
    public $text;
    public $date;

    // Конструктор: вызывается автоматически при создании объекта (new Message)
    public function __construct($name, $email, $text)
    {
        $this->name  = $name;
        $this->email = $email;
        $this->text  = $text;
        $this->date  = date('d.m.Y H:i');
    }

    // Метод: сохраняет заявку в файл messages.json
    public function save()
    {
        $messages   = self::getAll();
        $messages[] = [
            'name'  => $this->name,
            'email' => $this->email,
            'text'  => $this->text,
            'date'  => $this->date
        ];
        // JSON_UNESCAPED_UNICODE — кириллица остаётся читаемой,
        // JSON_PRETTY_PRINT — файл красиво отформатирован
        file_put_contents('messages.json', json_encode($messages, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
    }

    // Статический метод: возвращает все заявки из файла
    public static function getAll()
    {
        if (!file_exists('messages.json')) {
            return [];
        }
        $data = file_get_contents('messages.json');
        return json_decode($data, true) ?: [];
    }

    // Статический метод: сколько свободных мест осталось
    public static function freeSeats($total = 15)
    {
        $taken = count(self::getAll());
        $free  = $total - $taken;
        // Тернарный оператор не даёт уйти в минус
        return $free > 0 ? $free : 0;
    }
}
