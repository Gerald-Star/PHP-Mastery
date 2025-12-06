<?php

$age_output = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $birthdate = $_POST['birthdate'];

  if (!empty($birthdate)) {
    $today = new DateTime();
    $dob = new DateTime($birthdate);

    if ($dob > $today) {
      $error = "Birthdate cannot be in the future!";
    } else {
      $diff = $today->diff($dob);
      $age_output = "{$diff->y} years, {$diff->m} months, {$diff->d} days";
    }
  }
}


?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EXACT AGE CALCULATOR (Years, Months, Days)</title>
</head>

<body>

  <form method="POST">
    <h2>Exact AgeCalculator</h2>
    <label>Enter Date of Birth</label>
    <input type="date" name="birthdate" required><br><br>
    <button type="submit">Get Exact Age</button>

  </form>



  <?php 

  if ($age_output) {
    echo "<h2>Your Exact Age: $age_output</h2>";
  }

  if($error) {
    echo "<p style='color:red;'>$error</p>";
  }
  
  
  ?>
</body>

</html>