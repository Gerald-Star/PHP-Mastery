<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>INTEGERS</title>
</head>

<body>

  <h2>Write a PHP program to check whether an integer is odd or even.</h2>
  <form action="" method="GET">
    <input type="number" name="num" placeholder="Enter an integer" required>
    <input type="submit" name="submit" id="">
  </form>

  <?php 

  if (isset($_GET['num'])) {
    $number = $_GET['num'];

    if ($number % 2 == 0) {
      echo "<h2>" . $number . " is an Even number.</h2>";
    } else {
      echo "<h2>" . $number . " is an Odd number.</h2>";
    }
  } else if (isset($_GET[""])) {
    $number = $_GET[""];
    if ($number % 2 == 0) {
      echo "<h2>" . $number . " is an Even number.</h2>";
    } else {
      echo "<h2>" . $number . " is an Odd number.</h2>";
    }
  
  }

  // using var_dump to show data type
  echo var_dump($number);

  echo "<br>";
  echo gettype($number);
  echo "<br>";
  echo is_int($number);
  echo "<br>";
  echo is_integer($number);
  echo "<br>";
  echo is_numeric($number);
  echo "<br>";
  echo is_float($number);
  echo "<br>";
  echo is_double($number);
  echo "<br>";
  echo is_string($number);
  echo "<br>";
  echo is_bool($number);
  echo "<br>";

  $num = 22;
  $num1 = 3.14;
  $num2 = "Hello";

  echo var_dump($num); // integer
  echo "<br>";
  echo var_dump(is_int($num));  // true
  echo "<br>";
  echo var_dump(is_float($num1)); // false
  echo "<br>";
  echo var_dump(is_string($num2)); // false
  echo "<br>";
  echo var_dump(is_numeric($num2)); // false
  echo "<br>";
  echo var_dump(is_bool($num2)); // false
  echo "<br>";
  echo var_dump($num1); // float


  // Infinity in PHP
  // What is infinity in PHP? 
  // Infinity is a special value that represents a number that is larger than any finite number.
  // In PHP, infinity is represented by the constant INF.
  // You can create an infinite value by dividing a number by zero.
  // PHP_FLOAT_MAX constant represents the largest representable floating point number.
  // When a calculation exceeds this value, it results in infinity.
  // is_finite() function can be used to check if a value is finite or infinite.
  // is_infinite() function can be used to check if a value is infinite.

  echo "<h2>Infinity</h2>";
  $infinity = 1.0;
  echo "<br>";
  echo var_dump($infinity); // float(INF)
  echo "<br>";

  echo is_finite(5); // true
  echo "<br>";
  echo is_infinite($infinity); // true
  echo "<br>";
  echo is_finite(log(0)); // false
  echo "<br>";
  echo is_finite(3000); // true
  echo "<br>";

  echo "<h2>using var_dump to show data type for T/F </h2>" ;
  echo var_dump(is_infinite($infinity)); // true
  echo "<br>";
  echo var_dump(is_finite(3000)); // true
  echo "<br>";
  echo var_dump(is_finite(log(0))); // false
  echo "<br>";
  echo var_dump(is_infinite(5)); // false
  echo "<br>";
  echo is_infinite(PHP_FLOAT_MAX * 2); // true
  echo "<br>";


  echo "<h2> Number in PHP is Nan</h2>";
  // NaN stands for "Not a Number". It is a special value that represents an undefined or unrepresentable value in mathematics.
  // In PHP, NaN is represented by the constant NAN.
  // You can create a NaN value by performing an invalid mathematical operation, such as dividing zero by zero or taking the square root of a negative number.
  // is_nan() function can be used to check if a value is NaN.
  // var_dump() function can be used to display the data type and value of a variable.
  // Example of NaN in PHP
  $nan_value = acos(8); // acos() of a number greater than 1 returns NaN
  echo var_dump($nan_value); // float(NAN)
  echo "<br>";
  echo is_nan($nan_value); // true
  echo "<br>";
  echo var_dump(is_nan($nan_value)); // true
  echo "<br>";
  echo "<br>";

  $a = 8;
  $b = 10;
  $c = acos(8);
  echo var_dump(acos(8)); // float(NAN)
  echo "<br>";
  echo var_dump(is_nan($c)); // true
  echo "<br>";
  echo is_nan($c); // true

  echo "<br>";
  
  ?>
</body>

</html>