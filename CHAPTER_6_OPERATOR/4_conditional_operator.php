<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Conditional Operator</title>
</head>

<body>

  <?php 
   /*
  *The conditional operator, also known as the ternary operator, is a shorthand way to write conditional statements in PHP.
  It allows you to evaluate a condition and return one of two values 
  based on whether the condition is true or false.
  The syntax of the conditional operator is as follows:

  It calls the operator "ternary" because it takes three operands:
  1. A condition to evaluate
  2. A value to return if the condition is true
  3. A value to return if the condition is false

  if condition is true ? value_if_true : value_if_false;
  it executes the first statement (value_if_true) if the condition is true,
  otherwise, it executes the second statement (value_if_false).

  The ternary operator is a concise way to write simple conditional statements,
  and it can help make your code more readable and compact.
  
  *?condition ? value_if_true : value_if_false;
  
  */
  $age = 18;

  // Using the conditional operator to check if the person is an adult or a minor
  $status = ($age >= 18) ? "Adult" : "Minor";

  echo "The person is an: " . $status; // Output: The person is an: Adult

  echo "<br>";

  $num = 10;

  // Using the conditional operator to check if the number is even or odd
  $parity = ($num % 2 == 0) ? "Even" : "Odd";

  echo "The number is: " . $parity; // Output: The number is: Even
  
  echo "<br>";
  $score = 85;

  $stdScore = ($score >= 60) ? "Passed" :  "Failed";
  echo "The student that scored ".$score." is: ". $stdScore;
  
  ?>



</body>

</html>