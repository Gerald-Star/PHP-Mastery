<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Numerical Strings</title>
</head>

<body>

  <?php 
  // Numerical Strings
  // Strings that contain numbers only are called numerical strings.
  // Examples of numerical strings are "12345", "3.14159", and "10e5".
  $num_str1 = "12345";
  $num_str2 = "3.14159";
  $num_str3 = "10e5";
  $num_str4 = "";
  $num_str5 = "Hello123";
  $num_str6 = "word";
  echo var_dump($num_str1);
  echo "<br>";
  echo var_dump($num_str2);
  echo "<br>";
  echo var_dump($num_str3);
  echo "<br>";
  echo var_dump($num_str4);
  echo "<br>";
  echo "<br>";

  // To check whether a string is numerical or not, we can use the is_numeric() function.
  echo is_numeric($num_str1); // true
  echo "<br>";
  echo is_numeric($num_str2); // true
  echo "<br>";
  echo is_numeric($num_str4); // false
  echo "<br>";
  echo is_numeric($num_str5); // false
  echo "<br>";
  echo is_numeric($num_str6); // false

 echo "<br>";
 echo "<br>";

 $num7 = "100";
 $num8 = 20;
 echo $num7 + $num8; // 120
 echo "<br>";
 
  
  
  
  ?>

</body>

</html>