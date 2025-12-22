<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>STRING OPERATOR IN PHP</title>
</head>

<body>


  <?php 
  /*
  *String operators are used to manipulate and combine strings in PHP.
  They allow you to concatenate strings, repeat strings, and perform various string operations.
  Common string operators in PHP include:
  1. Concatenation Operator (.): Used to join two or more strings together.
  2. Concatenation Assignment Operator (.=): Used to append a string to an existing string variable.
  
  */
  $str1 = "Hello, ";
  $str2 = "World!";
  
  // Concatenation Operator (.)
  $greeting = $str1 . $str2;
  echo $greeting; // Output: Hello, World!
  echo "<br>";
  
  // Concatenation Assignment Operator (.=)
  $message = "PHP is ";
  $message .= "awesome!";
  echo $message; // Output: PHP is awesome!
  echo "<br>";
  echo "<br>";
  
  // Example 3: Using concatenation operator to build a sentence

  $students = "Alice ";
  $students .= "scored below average in math.";
  echo $students; // Output: Alice scored below average in math.
  echo "<br>";
  echo  "<br>";

  $names1 = "John";
  $names2 = " Emmy";
  $names3 = $names1 . $names2 . " and Mike are friends.";
  echo $names3; // Output: John Emmy and Mike are friends.
  echo "<br>";

  
  $firstName = "Jane";
  $lastName = " Doe";
  $fullName = $firstName . " " . $lastName;
  echo "Full Name: " . $fullName; // Output: Full Name: Jane Doe
  echo "<br>";
  echo "<br>";

  $phrase = "Learning PHP";
  $phrase .= " is fun and exciting!";
  echo $phrase; // Output: Learning PHP is fun and exciting!


  ?>

</body>

</html>