<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PHP SIN; COS; TANG</title>
</head>

<body>

  <form action="" method="get">
    <input type="number" name="angle" placeholder="Enter angle in radians" required>
    <input type="submit" name="sub" value="sub">

  </form>

  <br>

  <br>
  <form action="" method="get">
    <input type="text" name="degree" placeholder="Enter angle in degrees" required>
    <input type="text" name="radian" placeholder="Enter angle in radians" required>


    <input type="submit" name="submit" value="submit">

  </form>
  <?php 
  // PHP SIN; COS; TANG
  // PHP provides built-in functions to calculate the sine, cosine, and tangent of an angle in radians.
  
  if (isset($_GET['sub'])){
    $angle = $_GET['angle'];
    echo "Angle in radians: ". $angle. "<br>";
    echo "<br>";
    $sin = sin($angle); // calculates the sine of the angle
    echo "Sine of " . $angle . " radians is: " . $sin;
    echo "<br>";
    echo "Cosine of " . $angle . " radians is: " . cos($angle);
    echo "<br>";
    echo "Tangent of " . $angle . " radians is: " . tan($angle);
    echo "<br>";
    


  } else {
    $angle = 0.5; // default angle in radians
    echo "No angle provided. Using default angle in radians: ". $angle. "<br>";
  }
  
  $angle = 0.5; // angle in radians

  echo "<br>";
  echo "<br>";

  if (isset($_GET['submit'])){
    $degree = $_GET['degree'];
    $radian = $_GET['radian'];
    echo "Angle in degrees: ". $degree. "<br>";
    echo "Angle in radians: ". $radian. "<br>";
    echo "<br>";
    $rad = deg2rad($degree); // converts degrees to radians
    $deg = rad2deg($radian); // converts radians to degrees
    echo "Degree is converted radian that is : ". $rad. "<br>";
    echo "Radian is converted degree that is : ". $deg. "<br>";
    echo "<br>";
  } else {
    $degree = 30; // default angle in degrees
    $radian = 0.5; // default angle in radians
    echo "No angle provided. Using default angle in degrees: ". $degree. "<br>";
    echo "No angle provided. Using default angle in radians: ". $radian. "<br>";
    echo "<br>";
  }

  echo "<br>";
  echo "<br>";

  

  $sine = sin($angle); // calculates the sine of the angle
  echo "Sine of " . $angle . " radians is: " . $sine;
  echo "<br>";

  $cosine = cos($angle); // calculates the cosine of the angle
  echo "Cosine of " . $angle . " radians is: " . $cosine;
  echo "<br>";

  $tangent = tan($angle); // calculates the tangent of the angle
  echo "Tangent of " . $angle . " radians is: " . $tangent;
  echo "<br>";
  echo "<br>";

  $max_num = array(1, 5, 3, 9, 2);
  echo "The maximum number is: " .max($max_num);


  
  ?>
</body>

</html>