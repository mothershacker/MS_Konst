<?php
// Начало сессии
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация</title>
    <!-- Подключение Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Подключение Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="styles/custom.css">
</head>
<body>
    <div class="container">
        <div class="row mt-3">
            <div class="col-2"><a href="index.php"><img src="./images/MSconstruction_logo_1.png" width="184" height="83" alt="" class="img-fluid"></a></div>
        </div>
    </div>
    <div class="container col-md-3 card" style="align-items: center; border: none; justify-self: center;">
        <h1 style="color: #E8471C;">Регистрация</h1>
        <form action="back/reg.php" method="post">
            <div class="mb-3">
              <input type="email" class="form-control" id="email" aria-describedby="email" name="email" placeholder="Почта">
              <div id="email" class="form-text"></div>
            </div>
            <div class="mb-3">
              <input type="password" class="form-control" id="password" name="password" placeholder="Пароль">
            </div>
            <button type="submit" class="btn btn-primary" style="background-color: #F5E7D3; color: #E8471C; border-style: none; align-self: center; width: 100%;">Зарегистрироваться</button>            
          </form>
          <p>Есть аккаунт? <a href="login.php" class="text-decoration-none" style="color: #E8471C;">Авторизация</a></p>
          <?php 
          // Вывод сообщения об ошибке, если оно есть
      if( $_SESSION['vmessage']){
      echo '<p class="msg">'.$_SESSION['vmessage'].'</p>';
      }
       // Очистка сессии от сообщения об ошибке
      unset($_SESSION['vmessage']);
    ?>
    </div>
    
</body>
</html>