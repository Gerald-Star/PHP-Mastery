<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>OPERATOR IN PHP</title>
</head>

<body></body>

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
  //? TYPES OF OPERATORs IN PHP
  /**
   * Operators are special symbols or keywords in PHP that perform operations on variables and values.
   * They are used to manipulate data and perform various tasks such as arithmetic calculations, comparisons, logical operations, and more.
   * They are used in expressions to produce a result based on the operands they operate on.
   * Operators take action on operand or set of operands and return a value.
   */
  /**
   * Arithmetic Operators: +, -, *, /, %, **
   * Assignment Operators: =, +=, -=, *=, /=, %=, .=
   * Comparison Operators: ==, ===, !=, !==, <, >, <=, >=
   * Increment/Decrement Operators: ++, -- 
   * Logical Operators: &&, ||, !
   * String Operators: ., .=
   * Array Operators: +, ==, ===, !=, !==, <>, isset(), empty()
   * Conditional (Ternary) Operator: ?:
   * Null Coalescing Operator: ??
   * Spaceship Operator: <=>
   * Error Control Operator: @
   * Type Operators: instanceof
   * Bitwise Operators: &, |, ^, ~, <<, >>
   * Execution Operator: ` (backticks)
   * Array Destructuring Operator: []
   * Group Use Declaration Operator: { }
   * Spread Operator: ...
   * Object Operator: ->
   * Nullsafe Operator: ?->
   */

  // Assignment Operator

  $a = 10;
  $b = 30;

  $c =  $a *= $b;
  $d = $a * $b;
  $e = $a /= $b;
  echo "The value of c is: " . $c;
  echo "<br>";
  echo "The value of d is: " . $d;
  echo "<br>";
  echo "The value of e is: " . $e;


  
  ?>
</body>

</html>