<?php
$cityList = array("Berlin", "Munich", "Hamburg", "Stuttgart");
$result = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $checkCity = trim($_POST['city']); // Get city from form

    // Check if city exists in the array
    $result = (in_array($checkCity, $cityList)) ? 
              "Yes, $checkCity is in the plan." : 
              "No, $checkCity is not in the plan.";
}
?>

<!DOCTYPE html>
<html>

<head>
  <title>City Checker</title>
</head>

<body>
  <h2>Check if a city is in our travel plan</h2>
  <p>User types a city in the input box.</p>

  <p>PHP checks if it exists in $cityList using in_array().</p>

  <p>The ternary operator prints Yes/No dynamically.</p>
  <form method="post">
    <label for="city">Enter City:</label>
    <input type="text" name="city" id="city" required>
    <button type="submit">Check</button>
  </form>

  <?php
    if ($result != "") {
        echo "<p><strong>$result</strong></p>";
    }
    ?>
</body>

</html>