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
    header('Location: ../registration.php');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['vmessage'] = "Неверный формат электронной почты";
    header('Location: ../registration.php');
    exit;
}

if (strlen($password) < 5) {
    $_SESSION['vmessage'] = "Минимум 5 символов";
    header('Location: ../registration.php');
    exit;
}

if (!preg_match('/^[a-zA-Z0-9]+$/', $password)) {
    $_SESSION['vmessage'] = "Пароль должен содержать только латинские буквы и цифры";
    header('Location: ../registration.php');
    exit;
}
// Проверка, существует ли пользователь в базе данных
$check_user = mysqli_query($conn, "SELECT * FROM user WHERE email = '$email'"); 
 
    if(mysqli_num_rows($check_user)==0){ 
        
        mysqli_query($conn, "INSERT INTO user (id, email, password) 
        VALUES (NULL, '$email', '$password')"); 
        
        $check_user = mysqli_query($conn, "SELECT * FROM user 
        WHERE email = '$email' AND password = '$password'"); 
        $user = mysqli_fetch_assoc($check_user); 

        $_SESSION['user'] = [ 
            "id" => $user['id'], 
            "email" => $user['email'], 
        ]; 
 
         
        header("Location: ../cabinet.php"); 
        exit();
    } 
    else{ 
        $_SESSION['vmessage'] = "Пользователь существует";
    header('Location: ../registration.php');
    exit;
    } 
        ?> 
