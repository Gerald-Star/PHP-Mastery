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
<html>

<head>
  <title>Exact Age Calculator</title>
</head>

<body>
  <h1>Exact Age Calculator</h1>

  <form method="POST">
    <label>Enter Date of Birth:</label><br>
    <input type="date" name="birthdate" required><br><br>
    <button type="submit">Get Exact Age</button>
  </form>

  <?php
if ($age_output) {
    echo "<h2>Your Exact Age: $age_output</h2>";
}

if ($error) {
    echo "<p style='color:red;'>$error</p>";
}
?>

</body>

</html>