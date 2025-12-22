<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Integer Operator</title>
</head>

<body>

  <form action="" method="GET">

    <input type="number" name="n1" placeholder="a value">
    <input type="number" name="n2" placeholder="a value">
    <input type="submit" name="sub">

  </form>

  <?php 

  if (isset ($_GET['sub'])) {
    $n1 = $_GET["n1"];
    $n2 = $_GET["n2"];
    echo "a = ".$n1;
    echo "<br>";
    echo "b = ".$n2;
    echo "<br>";
    echo "a + b = ".$n1 + $n2;
    echo "<br>";
    echo "a + b = ".$n1 - $n2;
  }
  
  
  ?>

</body>

</html>