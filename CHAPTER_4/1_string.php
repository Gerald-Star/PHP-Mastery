<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>String</title>
</head>

<!--Write a PHP program to get string from an input-->
<form action="" method="GET">
  <input type="text" name="str">
  <input type="submit" name="sub" id="">
</form>


<body>
  <?php 

  //? String in PHP
  // A string is a sequence of characters, such as letters, numbers, and symbols,
  // enclosed in single quotes (' ') or double quotes (" ").

  echo "<h2>String in PHP</h2>";
  echo "<br>";
  echo "<h3>String built-in methods</h3>";

  echo "strlen(): ";
  // strlen(): This function returns the length of a string.
  echo "<br>";
  echo "str_word-count(): ";
  // str_word_count(): This function counts the number of words in a string.
  echo "<br>";
  echo "strrev(): ";
  // strrev(): This function reverses a string.
  echo "<br>";
  echo "strpos(): ";
  // strpos(): This function finds the position of the first occurrence of a substring in a string.
  echo "<br>";
  echo "str_replace(): ";
  // str_replace(): This function replaces all occurrences of a search string with a replacement string.


  $str = "Hello, welcome to PHP programming.";
  echo "<br>";
  $str2 = 'Hello, welcome to PHP programming.';
  echo '<br>';
  //$str3 = "Make is rainy "ohh yeah" today"; // syntax error
  $str3 = 'Make is rainy "ohh yeah" today';
  echo '<br>';
  $str4 = "It's a sunny day";
  echo '<br>';
  $name = "John";
  $greeting = "Hello, $name! Welcome to PHP.";
  echo $greeting;
  echo "<br>";
  
  // Incorrect way to use single quotes with apostrophe
  $many = "It's a sunny day"; // This will cause a syntax error
  $incorrect = 'Yes, $many'; // This will cause a syntax error
  echo $incorrect;
  echo "<br>";

  // Correct way to use single quotes with apostrophe
  $correct = 'Yes, it\'s a sunny day'; // Using backslash to escape the apostrophe
  echo $correct;
  echo "<br>";

  $text = "Hello, welcome to PHP programming.";
  $std = " Students, $text ";
  echo $std;


  // Using string functions
  echo "<br>";
  echo "Length of string: " . strlen($text); // Outputs the length of the string
  echo "<br>";
  echo "Word count: " . str_word_count($text); // Outputs the number of words in the string
  echo "<br>";
  echo "Reversed string: " . strrev($text); // Outputs the reversed string
  echo "<br>";
  echo "Position of 'PHP': " . strpos($text, "PHP"); // Outputs the position of 'PHP' in the string
  echo "<br>";
  echo "Replace 'PHP' with 'JavaScript': " . str_replace("PHP", "JavaScript", $text); // Outputs the string with 'PHP' replaced by 'JavaScript'
  echo "<br>";

  

// Write a PHP program to get string from user and display its length, word count, reversed string, position of a substring, and replaced string.
  if(isset($_GET['sub'])){
    $user_str = $_GET['str'];
    echo "<h3>User Input String Analysis:</h3>";
    echo "Original String: " . $user_str . "<br>";
    echo "Length of string: " . strlen($user_str) . "<br>";
    echo "Word count: " . str_word_count($user_str) . "<br>";
    echo "Reversed string: " . strrev($user_str) . "<br>";
    
    // For demonstration, let's find the position of the substring 'PHP' if it exists
    $substring = "PHP";
    $position = strpos($user_str, $substring);
    if ($position !== false) {
        echo "Position of '$substring': " . $position . "<br>";
    } else {
        echo "'$substring' not found in the string.<br>";
    }
    
    
    // Replace 'PHP' with 'JavaScript' in the user input string
    $replaced_str = str_replace("PHP", "JavaScript", $user_str);
    echo "String after replacement: " . $replaced_str . "<br>";
  }
  
  ?>

</body>

</html>