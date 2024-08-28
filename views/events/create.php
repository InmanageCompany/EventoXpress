<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Homes</title>

  <link rel="icon" type="image/x-icon" href="" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?php echo APP_URL ?>views/css/style.css">
</head>

<body>
  <section id="Salones">
    <div class="container">
      <hr>
      <form action="<?php echo APP_URL ?>users/create.php" method="POST">
        Esto es un formulario para crear
        <br>
        Name: <input type="text" name="name"><br>
        Age: <input type="number" name="age"><br>
        <input type="submit" value="Submit">
      </form>
      <hr>
    </div>
  </section>
</body>

</html>