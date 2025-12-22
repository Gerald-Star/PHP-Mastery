<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dynamic Checker - Array Ternary Operator</title>
</head>

<body>
  <h2>The ternary operator generates the response.</h2>
  <h2>To any city name you want to test (e.g., "Cologne", "Berlin").</h2>

  <h2>in_array() searches inside the array and returns true or false.</h2>


  <?php 
  $city = array("Berlin", "Munich");

  // Check if Berlin exists inside the array
  $cityName = (in_array("Berlin", $city) ) ? "yes" : "No";
  echo "Is the city part of our plan to visit? : ". $cityName;

  echo "<br>";
  echo "<br>";
  
  // Example 2
  echo "<h2>Example 2</h2> ";
  $cityList = array("Berlin", "Munich", "Hamburg", "Stuttgart");

  // The city you want to check
  $checkCity = "Lagos";
  $result = (in_array($checkCity, $cityList))? "Yes, $checkCity is in the plan." 
                                              : "No, $checkCity is not in the plan.";
  echo $result;
  ?>

</body>

</html>