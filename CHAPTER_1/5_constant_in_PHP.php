<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Constant in PHP</title>
</head>

<body>

  <?php

  //? Constant in PHP

  //! What is a constant?
  // A constant is a fixed value that cannot be changed during the execution of a script.
  // Constants are used to store values that should remain the same throughout the program.

  //! How to define a constant in PHP?
  // In PHP, you can define a constant using the define() function or the const keyword.


  //? Use cases of using constants
  // Configuration settings (e.g., database connection details)
  // Application settings (e.g., site name, version)
  // Mathematical constants (e.g., PI)
  
  
  // Using define() function

//* Defining constants define(constant_name, constant_value, case sensitive)
  

  define("NAME", "Faisal Tamir"); // Example of constant without quotes (not recommended)
  echo NAME; // Outputs: Faisal Tamir // Accessing the constant and using small letter causes error

echo "\n"; // New line
echo "<br>"; // HTML line break


define("AGE", 25); // Example of constant with integer value
echo AGE; // Outputs: 25

echo"\n"; // New line
echo "<br>"; // HTML line break

// constant value does not change unlike variables
// NAME = "John Doe"; // This will cause an error if uncommented

$studyHours = 5;
echo $studyHours; // Outputs: 5, if you change the value of variable it will give you the new value

echo "\n"; // New line
echo "<br>"; // HTML line break

// Let's check the constant value again
define ("STUDIES", "Computer Science");
echo STUDIES; // Outputs: Computer Science
// change the value of constant will give error
// STUDIES = "Mathematics"; // This will cause an error if uncommented

echo "\n"; // New line
echo "<br>"; // HTML line break

//!Example
//! USAGE OF CONSTANTS
// Once defined, you can use constants anywhere in your code without the dollar sign ($).


//! Why use constants?
  // Constants provide a way to define values that should not change, improving code readability and maintainability.
  // They help prevent accidental modifications to important values in your code.


  // Constants cannot be changed or undefined once they are set.
  // Constants are case-sensitive by default.
  // Uses an identifier. It is the identifier name which has constant value.
  // It means its value cannot be changed during the script execution.
  // It start with letter or underscore except $ sign
  // it has a global scope
  

  // The following line would cause an error if uncommented:
    
  // define("SITE_NAME", "Another Website"); // This will cause an error
  
  // Constants are global and can be accessed from any scope within the script.

  // For example, you can access constants inside functions:

  
  
  define("SITE_NAME", "My Awesome Website");
  define("MAX_USERS", 100);

  // Using const keyword
  const PI = 3.14159;
  const APP_VERSION = "1.0.0";


  echo "Welcome to " . SITE_NAME . "\n"; // Outputs: Welcome to My Awesome Website
  echo "\n"; // New line
  echo "<br>"; // HTML line break

  echo "The maximum number of users allowed is " . MAX_USERS . "\n"; // Outputs: The maximum number of users allowed is 100
  echo "\n"; // New line
  echo "<br>"; // HTML line break

  echo "The value of PI is approximately " . PI . "\n"; // Outputs: The value of PI is approximately 3.14159
  echo "\n"; // New line
  echo "<br>"; // HTML line break

  echo "Application Version: " . APP_VERSION . "\n"; // Outputs: Application Version: 1.0.0
  echo "\n"; // New line
  echo "<br>"; // HTML line break

  
//! Accessing constants inside a function - constant are globally- you can access them from anywhere
  define("WEB_NAME", "My Trivia Website");
  
  function displaySiteInfo() {
      echo "Site Name inside function: " . WEB_NAME . "\n";
  }

  displaySiteInfo(); // Outputs: Site Name inside function: My Awesome Website
  
// Another Example

define("LANGUAGE", "PHP");

function showLanguage() {
  echo "The programming language is " . LANGUAGE . "\n";
  // define("LANGUAGE", "JavaScript"); // This will cause an error if uncommented
}

showLanguage(); // Outputs: The programming language is PHP
  

  //? Constant Arrays
echo "<br>";

  define("FRUITS", array("Apple", "Banana", "Orange"));
  echo FRUITS[1]; // Outputs: Banana
  echo "\n"; // New line
  echo "<br>"; // HTML line break
  echo FRUITS[2]; // Outputs: Orange
echo "\n"; // New line
echo "<br>"; // HTML line break

  // Note: As of PHP 7, you can also define constant arrays using the const keyword:
  const VEGETABLES = ["Carrot", "Broccoli", "Spinach"];
  echo VEGETABLES[0]; // Outputs: Carrot
  echo "\n"; // New line
  echo "<br>"; // HTML line break
  echo VEGETABLES[2]; // Outputs: Spinach

  echo "\n"; // New line
  echo "<br>"; // HTML line break
  
  ?>

</body>

</html>