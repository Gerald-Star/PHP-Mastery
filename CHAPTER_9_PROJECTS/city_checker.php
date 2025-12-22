<?php
$cityList = array("Berlin", "Munich", "Hamburg", "Stuttgart");
$result = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get user input and split by commas
    $inputCities = explode(",", $_POST['city']);
    
    $foundCities = [];
    $notFoundCities = [];

    foreach ($inputCities as $city) {
        $city = trim($city); // Remove extra spaces

        // Case-insensitive check
        if (in_array(strtolower($city), array_map('strtolower', $cityList))) {
            $foundCities[] = $city;
        } else {
            $notFoundCities[] = $city;
        }
    }

    // Prepare result message
    $result = "";
    if (!empty($foundCities)) {
        $result .= "Yes, the following cities are in the plan: " . implode(", ", $foundCities) . ".<br>";
    }
    if (!empty($notFoundCities)) {
        $result .= "No, the following cities are not in the plan: " . implode(", ", $notFoundCities) . ".";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
  <title>City Checker</title>
</head>

<body>
  <h1> Features</h1>
  <h2>Check if cities are in our travel plan</h2>


  <p>Case-insensitive: “berlin”, “BERLIN”, or “Berlin” all match</p>

  <p>Multiple cities: Input like Berlin, Cologne, Hamburg.</p>

  <p>Clear output: Separates cities found and not found in the plan.</p>
  <form method="post">
    <label for="city">Enter City (or multiple, separated by commas):</label>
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