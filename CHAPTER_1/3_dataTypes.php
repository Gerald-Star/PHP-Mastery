<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Types in PHP</title>
</head>

<body>


  <?php

  //? Data Types in PHP

  //! What are Data Types?
  // Data types are classifications that specify the type of data a variable can hold.
  //! Why are Data Types important?
  // They help ensure that data is used correctly and consistently throughout a program.
  //! Common Data Types in PHP:
  // 1. Integer: Whole numbers without decimal points (e.g., 1, -5, 100)
  // 2. Float (or Double): Numbers with decimal points (e.g., 3.14, -0.5)
  // 3. String: A sequence of characters enclosed in quotes (e.g., "Hello, World!")
  // 4. Boolean: Represents two possible values: true or false
  // 5. Array: A collection of values stored in a single variable
  // 6. Object: An instance of a class that can hold both data and functions
  // 7. NULL: Represents a variable with no value


  // Integer
  $intVar = 42;
  echo "Integer: " . $intVar . "\n";
  echo "<br>"; // HTML line break


  $sum1 = 10 +5;
  $sum2 = 5;
  $add = $sum1 + $sum2;
  echo "The sum of the numbers is: ".$add;
  echo "\n";
  echo "<br>";
  

  // Float
  $floatVar = 3.14;
  echo "Float: " . $floatVar . "\n";
  echo "<br>"; // HTML line break

  // String
  $stringVar = "Hello, PHP!";
  echo "String: " . $stringVar . "\n";
  echo "<br>"; // HTML line break

  // String with double and single quotes
  $singleQuoteString = 'This is a string in single quotes.';
  $doubleQuoteString = "This is a string in double quotes.";
  echo $singleQuoteString . "\n";

  // Using escape characters
  echo "He said, \"Hello!\"\n"; // Double quotes inside double quotes

  echo "<br>"; // HTML line break
  
  // Double quotes allow variable interpolation
  $name = "Alice";
  echo "Hello, $name!\n"; // Outputs: Hello, Alice!
  echo "<br>"; // HTML line break


  //single quotes does not allow variable interpolation
  echo 'Hello, $name!' . "\n"; // Outputs: Hello, $name!
  echo "<br>"; // HTML line break

  // Using single quotes with escape character
  echo 'It\'s a beautiful day!' . "\n"; // Outputs: It's a beautiful day!
  echo "<br>"; // HTML line break


  // Using single quotes with double quotes inside
  echo 'He said, "Hello!"' . "\n"; // Outputs: He said, "Hello!"
  echo "<br>"; // HTML line break


  // Using double quotes with single quotes inside
  echo "It's a beautiful day!" . "\n"; // Outputs: It's a beautiful day!
  echo "<br>"; // HTML line break

  echo "He said, 'Hello!'" . "\n"; // Outputs: He said, 'Hello!'
  echo "<br>"; // HTML line break


  // String types

  //strlen() function to get and count the length of string
  $sampleString = "Hello, World!";
  $length = strlen($sampleString);
  echo "The length of the string '$sampleString' is: " . $length . "\n";
  echo "<br>"; // HTML line break


  // str_word_count() function to count the number of words in a string
  $wordCount = str_word_count($sampleString);
  echo "The number of words in the string '$sampleString' is: " . $wordCount . "\n";
  echo "<br>"; // HTML line break


  // strrev() function to reverse a string
  $reversedString = strrev($sampleString);
  echo "The reversed string of '$sampleString' is: " . $reversedString . "\n";
  echo "<br>"; // HTML line break

  //? Boolean
  $boolVar = true;
  echo "Boolean: " . ($boolVar ? 'true' : 'false') . "\n";
  echo "<br>"; // HTML line break

  $boolVarFalse = false;
  echo "Boolean: " . ($boolVarFalse ? 'true' : 'false'). "\n";
  echo "<br>"; // HTML line break


  //? NULL
  // What is NULL?
  // NULL is a special data type in PHP that represents a variable with no value.
  // It indicates the absence of any data or value.
  // A variable is considered NULL if it has been assigned the constant NULL, has not been assigned any value, or has been unset using the unset() function.
  
  $nullVar = NULL;
  echo "NULL: " . var_export($nullVar, true) . "\n";
  echo "<br>"; // HTML line break


  //? What is the difference between NULL and an empty string?  $emptyString = "";
  // An empty string is a string data type that contains no characters, while NULL represents the absence of any value.
  // An empty string is still a defined value, whereas NULL indicates that a variable has no value at all.
  //! Example of an empty string
  $emptyString = "";
  
  echo "Empty String: '" . $emptyString . "'\n"; // Outputs: ''
  echo "<br>"; // HTML line break

  

  // What happens when you try to use a NULL variable?
  // What happens when you try to use an undefined variable?
  // Using a NULL variable will typically result in no output or a default value, depending on the context.
  // Using an undefined variable will generate a notice-level error in PHP, indicating that the variable has not been defined.

  // What is var_export() function?
  /* The var_export() function in PHP outputs or returns a parsable string representation of a
  variable, including its type and value. It is useful for debugging and inspecting variables.
  */

  // Undefined variable
  $undefinedVar;
  echo "Undefined Variable: " . var_export($undefinedVar, true) . "\n"; // Outputs: NULL
  echo "<br>"; // HTML line break


  // Using unset() function to unset a variable
  $tempVar = "I will be unset";
  unset($tempVar);
  echo "Temp Variable after unset: " . var_export($tempVar, true) . "\n"; // Outputs: NULL
  echo "<br>"; // HTML line break

  // When you try to use an unset variable, it behaves like an undefined variable and will generate a notice-level error in PHP.
  // However, in this case, we are using var_export() which will show NULL without throwing an error.
  // It's important to note that using unset() removes the variable from the current scope.


  //? var_dump() function
  // The var_dump() function in PHP is used to display structured information about one or more variables,
  // including their type and value. It is particularly useful for debugging purposes.

  $var1 = 10;
  $var2 = "Hello";
  $var3 = 3.14;
  $var4 = true;
  $var5 = NULL;
  var_dump($var1); // Outputs: int(10) that 10 is an integer
  var_dump($var2); // Outputs: string(5) "Hello" that Hello is a string with length 5
  var_dump($var3); // Outputs: float(3.14) that 3.14 is a float
  var_dump($var4); // Outputs: bool(true) that true is a boolean
  var_dump($var5); // Outputs: NULL that the variable is NULL
 
  echo "<br>"; // HTML line break

  ?>
</body>

</html>