<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ternary Operator</title>
</head>

<body>

  <form action="" method="GET">

    <input type="text" name="n1">
    <input type="submit" name="sub">

  </form>

  <?php 
  // Using ternary operator
  
  if(isset($_GET["sub"])){
    $n1 = $_GET["n1"]; 
    
    $n = ($n1 % 2 == 0) ? "Even" : "Odd";
    echo " The number is: ".$n;
  }
  
  ?>

</body>

</html>