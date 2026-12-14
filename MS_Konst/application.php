<?php
session_start();
if(!isset($_SESSION['user'])){
  header('Location: registration.php');
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Заявка</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="styles/custom.css">
</head>
<body>
    <div class="container">
        <div class="row mt-3">
            <div class="col-2"><a href="index.php"><img src="./images/MSconstruction_logo_1.png" width="184" height="83" alt="" class="img-fluid"></a></div>
        </div>
    </div>
    <div class="container col-md-3 col-mb-6 card" style="align-items: center; border: none;">
        <h1 style="color: #E8471C;">Заявление</h1>
        <form action="back/app.php" method="post">
            <div class="mb-3">
              <input type="text" class="form-control" name="name" placeholder="Имя">
            </div>
            <div class="mb-3">
              <input type="tel" class="form-control"  name="phone" placeholder="Номер" value="+7">
            </div>
            <div class="mb-3">
              <input type="text" class="form-control" id="message" name="message" placeholder="Оставьте сообщение">
            </div>
            <button type="submit" class="btn btn-primary" style="background-color: #F5E7D3; color: #E8471C; border-style: none; width: 100%;">Отправить</button>
          </form>
          <?php 
      if( $_SESSION['vmessage']){
      echo '<p class="msg">'.$_SESSION['vmessage'].'</p>';
      }
      unset($_SESSION['vmessage']);
    ?>
    </div>
</body>
</html>