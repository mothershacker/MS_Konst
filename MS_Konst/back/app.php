
session_start();

require_once('connect.php');
$name = $_POST['name'];
$phone = $_POST['phone'];
$message = $_POST['message'];
$user_id = $_SESSION['user']['id'];

$today = date("Y-m-d H:i:s");

if (empty($name)) {
    $_SESSION['vmessage'] = "Введите имя";
}

if (empty($phone)) {
    $_SESSION['vmessage'] = "Введите телефон";
}elseif (!preg_match('/^(?:\+7|8)[0-9]{10}$/', $phone)) {
    $_SESSION['vmessage'] = "Неверный формат телефона. Телефон должен начинаться с +7 или 8 и состоять из 11 цифр";
}

if (empty($message)) {
    $_SESSION['vmessage'] = "Введите описание заявки";
}

$_SESSION['applicat'] = [
    "name" => $applicat['name'],
    "phone" => $applicat['phone']
];

// Запись заявки в базу данных

mysqli_query($conn, "INSERT INTO `application` (`id`,`user_id`, `name`, `phone`, `message`,`time_create`) VALUES (NULL, `$user_id`,'$name', '$phone', '$message', '$today')");

header("Location: ../cabinet.php");
exit;

---------
<?php
session_start();

require_once('connect.php'); // подключение к базе данных

// получение данных из формы
$name = $_POST['name'];
$phone = $_POST['phone'];
$message = $_POST['message'];
$user_id = $_SESSION['user']['id']; // получение ID пользователя из сессии

$today = date("Y-m-d H:i:s"); // текущая дата и время

// валидация данных
if (empty($name)) {
    $_SESSION['vmessage'] = "Введите имя";
    header("Location: ../application.php"); // редирект на форму, если имя не введено
    exit;
}

if (empty($phone)) {
    $_SESSION['vmessage'] = "Введите телефон";
    header("Location: ../application.php"); // редирект на форму, если телефон не введен
    exit;
} elseif (!preg_match('/^(?:\+7|8)[0-9]{10}$/', $phone)) {
    $_SESSION['vmessage'] = "Неверный формат телефона. Телефон должен начинаться с +7 или 8 и состоять из 11 цифр";
    header("Location: ../application.php"); // редирект на форму, если телефон введен неверно
    exit;
}

if (empty($message)) {
    $_SESSION['vmessage'] = "Введите описание заявки";
    header("Location: ../application.php"); // редирект на форму, если описание заявки не введено
    exit;
}

// подготовка запроса к базе данных
mysqli_query($conn, "INSERT INTO `application` (`id`, `user_id`, `name`, `phone`, `message`, `time_create`) VALUES (NULL, `$user_id`,'$name', '$phone', '$message', NOW()");


// проверка на ошибки
if (mysqli_error($conn)) {
    $_SESSION['vmessage'] = "Ошибка при записи заявки в базу данных";
    header("Location: ../application.php"); // редирект на форму, если произошла ошибка
    exit;
}

// создание сессии
$_SESSION['applicat'] = [
    "name" => $name,
    "phone" => $phone
];

// редирект на страницу кабинета
header("Location: ../cabinet.php");
exit;
?>