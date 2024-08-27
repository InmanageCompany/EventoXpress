<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title> homes </title>

  <link rel="icon" type="image/x-icon" href="" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?php echo APP_URL ?>views/css/style.css">
</head>

<html>

    <section id="Salones">
        <div class="container">
            <hr>
            <form action="<?php echo APP_URL ?>users/create.php" method="POST">
                esto es un form para crear
                Name:<input name="name"><br>
                Age:<input name="age"><br>
                <input type="submit">
            </form>
            <hr>
        </div>
    </section>
</html>