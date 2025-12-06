<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Form</title>
</head>

<form action="" method="get">
  <input type="number" name="n1" placeholder="Number 1"><br> <br>
  <input type="number" name="n2" placeholder="Number 2"><br><br>
  <input type="submit" name="sub">
</form>

<body>




  <?php

  if (isset($_GET["sub"])){
  $n1 = $_GET["n1"];
  $n2 = $_GET["n2"];
  $sum = $n1 * $n2;
  $add = $n1 + $n2;
  $subtract = $n1 - $n2;
  $divide = $n1 / $n2;

  echo "The multiplication of numbers is  = ".$sum;
  echo "\n";
  echo "<br>";
  echo "The addition of numbers is = ".$add; 
  echo "<br>";
  echo "The subtraction of numbers is = ".$subtract;
  echo "<br>";

  }

  // what does isset() do?
  // The isset() function in PHP is used to check if a variable is set and is not NULL.
  // It returns true if the variable exists and has a value other than NULL, otherwise it returns false.
  // This is commonly used to check if form data has been submitted or if a variable has been initialized.


  // In a real application, you would typically process the form data here,
  // save it to a database, send an email, etc.


  ?>
</body>

</html>