<?php
// Начало сессии
session_start();
// Подключение к базе данных
require_once('connect.php');
// Получение данных из формы
$email = $_POST['email'];
$password = md5($_POST['password']);
// Валидация
if (empty($email) || empty($password)) {
    $_SESSION['vmessage'] = "Заполните поля";
    header('Location: ../login.php');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['vmessage'] = "Неверный формат электронной почты";
    header('Location: ../login.php');
    exit;
}

// Проверка, существует ли пользователь в базе данных
$check_user = mysqli_query($conn, "SELECT * FROM user WHERE `email` = '$email' AND `password` = '$password'"); 
 
    if (mysqli_num_rows($check_user)>0){ 
 
        $user = mysqli_fetch_assoc($check_user); 
        if ($email == 'scn.pro@mail.ru' && $password == md5('admin')) {
            // Создаем сессию admin
            $_SESSION['admin'] = [
                "id" => $user['id'], 
                "email" => $user['email'], 
            ]; 
            // Перенаправляем на страницу admin
            header("Location:../admin.php");
            exit;
        }
        // Создаем сессию user
        $_SESSION['user'] = [ 
            "id" => $user['id'], 
            "email" => $user['email'], 
            
        ]; 
        // Перенаправляем на страницу cabinet
        header("Location: ../cabinet.php"); 
        exit;
    } 
    // Если пользователь не найден, установить сообщение об ошибке и перенаправить на страницу авторизации
    else{ 
        $_SESSION['vmessage'] = "Неккоректные данные";
    header('Location: ../login.php');
    exit;
    } 
 
?>