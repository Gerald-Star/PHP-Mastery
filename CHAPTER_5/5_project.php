<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PHP TO GET USER</title>
</head>

<body>
  <!---Write a PHP program to get two number from user to find
   their cubes, and add both to get another number which divide cube result and after division
-->
  <form action="" method="GET">

    <input type="number" name="num1" placeholder="Enter first number" required>
    <br><br>
    <input type="number" name="num2" placeholder="Enter second number" required>
    <br><br>
    <input type="number" name="x" placeholder="Enter third number" required>
    <br><br>
    <input type="submit" name="sub" value="submit">


  </form>


  <?php 
  // PHP TO GET USER
  // Write a PHP program to get two number from user to find
  // their cubes, and add both to get another number which divide cube result and after division

  if (isset($_GET['sub'])){
    $num1 = $_GET['num1'];
    $num2 = $_GET['num2'];

    $num1_cube = $num1 * $num1 *$num1;
    $num2_cube = $num2 * $num2 *$num2;
    echo "Cube of ".$num1." is: ".$num1_cube;
    echo "<br>";
    echo "Cube of ".$num2." is: ".$num2_cube;
    echo "<br>";

    $add = $num1_cube + $num2_cube;
    echo "Sum of cubes of ".$num1." and ".$num2." is: ".$add;
    echo "<br>";
    $x = $_GET['x'];
    $result = $add / $x;
    echo "The final result is = ".$result;   
  }
  ?>


</body>



</html>