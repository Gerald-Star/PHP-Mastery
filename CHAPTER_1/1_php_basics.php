<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PHP Mastery</title>
</head>

<body>


  <?php


  /*
    This is a multi-line comment in PHP
    It can span multiple lines
  */

  // Outputting text to the browser
  

 // Outputting text to the browser
echo "Hello, World\n";  // New line

echo "What are you doing?\n";

echo "I am learning PHP!\n";

echo "This is fun!\n";

// Make in h2 tags

echo "<h2>Learning PHP is exciting!</h2>\n";

echo "<h2> Let me here</h2>";
echo "<h2> I love PHP!</h2>";
echo "<h1> My name is Bob</h1>";

echo "<p> Who are we?</p>";

echo "<p> Where are we going?</p>\n";


//?  Variables in PHP
// A variable is a container that holds data or values.
// In PHP, variables are represented by a dollar sign ($) followed by the variable name.


// Variable Declaration and Initialization


// Variable declaration
$greeting;

// Variable initialization

$greeting = "Hello, PHP!";


echo "<br>";

$cookies = array("Chocolate Chip", "Oatmeal Raisin", "Sugar", "Peanut Butter");
echo $cookies[0];

echo "\n";  // Starts a newline
echo "<br>"; // HTML line break


$name = "Alice";
echo $name;


//? Arithmetic operations
echo "<br>";
$age = 20;
$class = 2;

$student = $age + $class;
echo $student;

echo "<br>";
echo $age - $class;

echo "<br>";

echo $age * $class;

echo "<br>";
echo $age / $class;

echo "<br>";

echo $age * $class;
// Using variables


// words you can#t use as variable names
/*
  $1stPlace; // Invalid: starts with a number
  $my-variable; // Invalid: contains a hyphen
  $class; // Invalid: 'class' is a reserved keyword in PHP
  $my variable; // Invalid: contains a space
  $echo; // Invalid: 'echo' is a reserved keyword in PHP
  $var; // Invalid: 'var' is a reserved keyword in PHP
  $function; // Invalid: 'function' is a reserved keyword in PHP
  $if; // Invalid: 'if' is a reserved keyword in PHP
  $while; // Invalid: 'while' is a reserved keyword in PHP
 */ 


 
?>

</body>

</html>