<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PHP Function Declaration</title>
</head>

<body>

  <?php

  //? Function Declaration and Usage

  
  //! what is a function?
  // A function is a reusable block of code that performs a specific task.
  
  //! Call a function.
  // To call a function, you simply use its name followed by parentheses.
  function sayHello() {
      echo "Hello from the function!\n";
  }

  sayHello();  // Calling the function
  echo "<br>"; // HTML line break


  function myFunc() {
    $course = "PHP for Beginners";
    echo $course; // 
  }
  
  myFunc();
  echo "\n"; // New line
  echo "<br>"; // HTML line break
  
  //! return Function
  // What is a return function or statement?
  // A return statement is used to send a value back from a function to the part of the program that called it.
  // A return function is a function that returns a value after performing its task.
  // It allows you to capture the output of the function for further use.
  
  //! Why is a return statement important?
  // It allows you to get results from functions and use them in your code.
  // It helps in modularizing code by breaking it into smaller, manageable pieces.
  
  function greetUser($name) {
      return "Hello, " . $name . "!";
  }

  //! Using the functions - with single argument
  echo greetUser("Alice") . "\n"; // Outputs: Hello, Alice!
  echo "\n"; // New line

  echo "<br>"; // HTML line break
  
  function studentScore($score) {
    return "What is the student score? " . $score;
  
  }

  echo studentScore(84) ."\n"; // Outputs: What is the student score? 84

  echo "\n"; // New line

  echo "<br>"; // HTML line break

  // Function with double argument to greet a user with full name
  function greetFullName($firstName, $lastName) {
      return "Hello, " . $firstName . " " . $lastName . "!";
  }

  echo greetFullName("John", "Doe") . "\n"; // Outputs: Hello, John Doe!

  echo "\n"; // New line


  echo "<br>"; // HTML line break
  
  function stateOfOrigin($state, $country) {
    return "I am from " . $state . ", ". $country;
  }

  echo stateOfOrigin("Cali", "USA") . "\n"; // Outputs: I am from Cali, USA

  echo "\n"; // New line
  echo "<br>"; // HTML line break

  
  function student($stdName, $stdAge) {
      return "Student Name: " . $stdName . ", Age: " . $stdAge;
  }

  echo student("Bob", 20). "\n"; // Outputs: Student Name: Bob, Age: 20
  echo "<br>"; // HTML line break

  
  // Function to add two numbers
  function addNumbers($a, $b) {
      return $a + $b;
  }

  $sum = addNumbers(5, 10);
  echo "The sum of 5 and 10 is: " . $sum . "\n"; // Outputs: The sum of 5 and 10 is: 15
  echo "<br>"; // HTML line break
  ?>

</body>

</html>