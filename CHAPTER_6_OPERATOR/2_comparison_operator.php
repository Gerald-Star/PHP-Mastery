<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>COMPARISON OPERATOR</title>
</head>


<body>
  <?php 

   /*
  *Comparison operators are used to compare two values or expressions in PHP.
  They evaluate the relationship between the operands and return a boolean value (true or false)
  based on the comparison result.
  Common comparison operators in PHP include:
  1. To check Equality (==): Checks if two values are equal.
  2. To check Identical Type (===): Checks if two values are equal and of the same type.
  3. To check Not Equal (!=): Checks if two values are not equal.
  4. To check Not Identical Type (!==): Checks if two values are not equal or not of the same type.
  5. Greater Than (>): Checks if the left value is greater than the right value
  6. Less Than (<): Checks if the left value is less than the right value 
  7.Greater than or Equal to (>=): Checks if the left value is greater than or equal to the right value
  8. Less than or Equal to (<=): Checks if the left value is less than or equal to the right value.
  
  */
  //? To check Equality (==)
  $a = 10;
  $b = 20;

  echo var_dump($a == $b); // false
  echo "<br>";

  echo var_dump($a != $b); // true
  echo "<br>";

  echo var_dump($a !== $b); // true
  echo "<br>";

  $a1 = 10;
  $b1 = 10;
  
  echo var_dump($a1 == $b1); // true
  echo "<br>";

  echo var_dump($a1 != $b1); // false
  echo "<br>";

  echo var_dump($a === $b); // true

  //? To check Identical Type (===)
  $c = 10;
  $d = "10";
  echo var_dump($c === $d); // false
  echo "<br>";

  echo var_dump($c == $d); // true

  echo var_dump($c !== $d); // true
  echo "<br>";

  echo var_dump($c != $d); // true

  
  
  
  
  ?>

</body>

</html>