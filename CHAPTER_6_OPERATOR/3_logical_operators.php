<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Logical Operators</title>
</head>

<body>
  <?php 
   /*
  *Logical operators are used to combine multiple conditions or boolean expressions in PHP.
  They evaluate the truthiness of the combined conditions and return a boolean value (true or false)
  based on the logical relationship between the operands.
  Common logical operators in PHP include:
  1. Logical AND (&&): Returns true if both operands are true.
  2. Logical OR (||): Returns true if at least one of the operands is true.
  3. Logical NOT (!): Returns true if the operand is false, and false if the operand is true.
  
  */
  $x = 10;
  $y = 20;
  $z = 15;

  // Logical AND (&&)
  if ($x < $y && $x < $z) {
    echo "$x is less than both $y and $z";
  } else {
    echo "$x is not less than both $y and $z";
  }
  echo "<br>";

  // Logical OR (||)
  if ($x < $y || $x > $z) {
    echo "$x is either less than $y or greater than $z";
  } else {
    echo "$x is neither less than $y nor greater than $z";
  }
  echo "<br>";

  // Logical NOT (!)
  if (!($x > $y)) {
    echo "$x is not greater than $y";
  } else {
    echo "$x is greater than $y";
  }

  echo "<br>";
  echo "<br>";

  $num1 = 5;
  $num2 = 10;
  $num3 = 15;
  $num4 = 5;

  if ($num1 < $num2 && $num3 < $num4){
    echo "Both conditions are true.";
  } else {
    echo " At least one condition is false.";
  }

  echo "<br>";
  echo "<br>";

  if ($num1 < $num2 && $num3 > $num4) {
    echo "Both conditions are true";
  } else {
    echo "At least one condition is false.";
  }

// 2. Logical OR (||): Returns true if at least one of the operands is true.
  echo "<br>";
  echo "<br>";

  if ($num1 < $num3 || $num2 > $num4) {
    echo "At least one condition is true.";
  } else {
    echo "Both conditions are false.";
  }
  echo "<br>";
  echo "<br>";

  if ($num1 > $num3 || $num2 < $num4) {
    echo "At least one condition is true.";
  } else {
    echo "Both conditions are false.";
  }
  echo "<br>";
  echo "<br>";

  echo var_dump(!($num1 < $num2)); // false
  echo "<br>";

  echo var_dump(!($num1 > $num2)); // true
  echo "<br>";

  echo var_dump(!($num3 == $num4)); // true
  echo "<br>";
  echo "<br>";
  
  echo var_dump(!($num3 === $num4)); // true
  echo "<br>";
  echo "<br>";

  echo var_dump(!($num1 == $num4)); // false
  echo "<br>";
  
  echo var_dump(!($num3 != $num4)); // false
  echo "<br>";
  
  echo var_dump(!($num1 == $num2)); // true
  echo "<br>";
  echo "<br>";


  // && returns true if both operands are true
  // && returns false if at least one of the operands is false
  $zip1 = 10;
  $zip2 = 10;
  $zip3 = 5;
  $zip4 = 5;
  echo var_dump($zip1 == $zip2 && $zip1 > $zip3); // true
  echo "<br>";
  echo var_dump($zip1 == $zip2 && $zip4 > $zip3); // false
  echo "<br>";
  echo "<br>";
  echo var_dump($zip1 == $zip2 || $zip1 > $zip3); // true
  echo "<br>";
  echo var_dump($zip4 > $zip3 || $zip1 < $zip2); // false
  echo "<br>";
  echo "<br>";

  
  echo var_dump(($zip1 == $zip2) && ($zip1 > $zip3)); // true
  echo "<br>";
  echo var_dump(($zip1 == $zip2) || ($zip4 > $zip10)); // true
  echo "<br>";
  echo var_dump(($zip1 == $zip2) && ($zip4 > $zip3)); // false
  echo "<br>";
  echo var_dump(($zip1 == $zip2) || ($zip4 > $zip3)); // false
  echo "<br>";
  echo "<br>";

  echo var_dump(($zip1 == $zip2) && (!($zip4 > $zip3))); // true
  echo "<br>";
  echo "<br>";

  



  
  //? Combining Logical Operators
  
  ?>
</body>

</html>