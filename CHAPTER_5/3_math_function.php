<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Math Function in PHP</title>
</head>

<body>

  <?php 
  // Math Functions in PHP
  // PHP provides several built-in math functions to perform various mathematical operations.
  // Use these functions to perform calculations easily.

  $a = 10;
  echo var_dump($a);
  echo "<br>";

  $min = min(10, 2, 5, 8);
  echo var_dump($min);
  echo $min;
  echo "<br>";

  $max = max(10, 2, 5, 8);
  echo var_dump($max);
  echo $max;
  echo "<br>";
  echo "<br>";

  $s_num = sqrt(64); // calculates the square root of 64
  echo var_dump($s_num);
  echo $s_num;
  echo "<br>";

  $r_num = round(4.6); // rounds 4.6 to the nearest integer
  echo var_dump($r_num);
  echo $r_num;
  echo "<br>";
  echo "<br>";

  echo tan(0.4); // calculates the tangent of 0.4 radians
  echo "<br>";

  echo cos(03); // calculates the cosine of 0.3 radians
  echo "<br>";

  echo sin(0.5); // calculates the sine of 0.5 radians
  echo "<br>";
  echo "<br>";

  echo pi(); // returns the value of π
  echo "<br>";

  echo abs(-15); // returns the absolute value of -15
  echo "<br>";
  echo "<br>";


  echo var_dump(is_nan($a)); // checks if $a is NaN (Not a Number)
  echo "<br>";


  $r_num = rand(1, 100); // generates a random number between 1 and 100
  echo var_dump($r_num);
  echo $r_num;
  echo "<br>";
  echo "<br>";

  $num = -10.5;
  echo "Absolute value of " . $num . " is: " . abs($num);
  echo "<br>";

  $num1 = 4.7;
  echo "Ceiling value of " . $num1 . " is: " . ceil($num1);
  echo "<br>";

  $num2 = 4.3;
  echo "Floor value of " . $num2 . " is: " . floor($num2);
  echo "<br>";

  $num3 = 16;
  echo "Square root of " . $num3 . " is: " . sqrt($num3);
  echo "<br>";

  $base = 2;
  $exp = 3;
  echo $base . " raised to the power of " . $exp . " is: " . pow($base, $exp);
  echo "<br>";

  $numbers = [10, 20, 5, 15];
  echo "Maximum value is: " . max($numbers);
  echo "<br>";
  echo "Minimum value is: " . min($numbers);
  echo "<br>";

  $num4 = 5.67;
  echo "Rounded value of " . $num4 . " is: " . round($num4);
  echo "<br>";

  $max_num = array(1, 5, 3, 9, 2);
  echo "The maximum number is: " .max($max_num);
  
  ?>

</body>

</html>