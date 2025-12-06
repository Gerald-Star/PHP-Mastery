<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>INPUT FORM</title>
</head>

<h2>Write a PHP Program to get a number from user to display its next and previous number</h2>

<form action="" method="GET">
  <input type="number" name="num" required>
  <input type="submit" name="sub">


</form>

<body>



  <?php 
  if (isset($_GET['sub'])){
    $num = $_GET['num'];
    echo "<br>";
    $n = $num +1;
    $p = $num -1;
    echo "<br>";
    echo "The Number entered is ".$num ;
    echo "<br>";
    echo "The Next Number entered is ".$n ;
    echo "<br>";
    echo "Previous Number entered is ".$p ;
  }
  
  ?>

</body>

</html>