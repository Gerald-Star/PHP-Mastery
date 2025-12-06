<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Chapter 2</title>
</head>

<body>

  <h1>Create and store Arrays in PHP, and access array elements</h1>
  <p>This is a placeholder page for Chapter 2: Store Arrays in PHP.</p>

  <?php 
  echo "<h2>Arrays in PHP</h2>";
  $lang = array("PHP", "JavaScript", "Python", "Java", "C++");
  echo $lang[0]; // Outputs: PHP
  echo "<br>";
  echo $lang[2]; // Outputs: Python
  echo "<br>";
  echo $lang[4]; // Outputs: C++
  echo "<br>";
  echo $lang[5];
  echo "<br>";
  echo $lang[-2];
  
  echo $lang[6];
  
  
  ?>

</body>


</html>