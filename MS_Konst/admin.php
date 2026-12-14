<?php
session_start();
if(!isset($_SESSION['admin'])){
    header('Location: registration.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="styles/custom.css">
</head>
<body>
    <div class="container">
        <div class="row mt-3">
            <div class="col-2"><img src="./images/MSconstruction_logo_1.png" width="184" height="83" alt="" class="img-fluid"></div>
        </div>
    </div>
    <div class="container mt-5">
        <div class="row text-center mt-3">
            <p class="text-decoration-underline">Список заявок</p>
        </div>
        <form action="back/exit.php" method="post" class="row justify-content-center">
            <button  class="btn btn-primary" style="background-color: #E8471C; color: white; border-style: none; width: 250px; height: 50px;">Выйти</button>
        </form>
    </div>
    <div class="container mt-3 w-75">
        <div class="row border-bottom mb-1 px-3 text-start">
            <div class="col-1 border-end">
                <p>№</p>
            </div>
            <div class="col-2 border-end">
                <p>Имя</p>
            </div>
            <div class="col-4">
                <p>Сообщение</p>
            </div>
        </div>
        <div class="row">
            <div class="card">
                <div class="card-body">
                    <div class="row text-start">
                        <div class="col-1">1</div>
                        <div class="col-2">Филипп</div>
                        <div class="col-4">Желаю заказать проектировку жилолого помещения</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>