<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Type Conversation</title>
</head>

<body>

  <?php 
  // Type Conversation
  // In PHP, type conversion is the process of converting a value from one data type to another.
  // PHP automatically converts types when necessary, but we can also manually convert types using type casting.

  $num_str = "100"; // string
  echo var_dump($num_str);
  echo "<br>";

  // Automatic type conversion
  $sum = $num_str + 50; // PHP converts $num_str to an integer
  echo var_dump($sum);
  echo "<br>";

  // Manual type conversion (type casting)
  $num_int = (int)$num_str; // converting string to integer
  echo var_dump($num_int);
  echo "<br>";

  $num_float = (float)$num_str; // converting string to float
  echo var_dump($num_float);
  echo "<br>";

  $bool_value = (bool)$num_str; // converting string to boolean
  echo var_dump($bool_value);
  echo "<br>";
  echo "<br>";

  $a ="3"; // string numeric integer
  echo var_dump($a);
  echo "<br>";
  $b =(int)$a;
  echo var_dump($b);

  echo "<br>";

  $num_a = (float)$a;
  echo var_dump($num_a);
  echo "<br>";
  
  $numb_b =  (bool)$a;
  echo var_dump($numb_b);
  echo "<br>";
  ?>

</body>

</html>