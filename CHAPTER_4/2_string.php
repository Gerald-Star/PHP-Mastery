<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Two Inputs</title>
</head>

<body>
  <h2>Write a PHP</h2>
  <form action="" method="GET">
    <input type="text" name="sub" placeholder="first_str" required>
    <input type="text" name="str" placeholder="second_str" required>
    <input type="submit" name="submit" id="">
  </form>


  <?php 
  if (isset($_GET['sub'])) {
    $first_str = $_GET['sub'];
    $second_str = $_GET['str'];

    echo "<h2>First String: " . $first_str . "</h2>"; "<br>";
    echo "<h2>Second String: " . $second_str . "</h2>"; "<br>";
    $pos = strpos($first_str,"");
    echo "Position of first occurrence of an empty string in the first string: " . $pos . "<br>";
    $replaced_str = str_replace($first_str, $second_str, $first_str);
    echo "<br>";
    echo $replaced_str;

  }
  ?>

</body>

</html>