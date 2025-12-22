<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Array Operators</title>
</head>

<body>
  <form action="" method="GET">
    <input type="text" name="n1" placeholder="Enter text">
    <br>
    <input type="text" name="n2" placeholder="Enter text">
    <br>

    <input type="submit" name="sub">
  </form>

  <?php 

   /*
  *Array operators are used to perform operations on arrays in PHP.
  They allow you to manipulate and compare arrays in various ways.
  Common array operators in PHP include:
  1. Union (+): Combines two arrays, adding elements from the second array to the first array.
  2. Equality (==): Checks if two arrays have the same key-value pairs, regardless of order.
  3. Identity (===): Checks if two arrays have the same key-value pairs in the same order and of the same types.
  4. Inequality (!=): Checks if two arrays do not have the same key-value pairs.
  5. Non-identity (!==): Checks if two arrays do not have the same key-value pairs in the same order or of different types.
  
  */
  $array1 = array("a" => "apple", "b" => "banana");
  $array2 = array("c" => "cherry", "d" => "date");

  // Union (+)
  $result = $array1 + $array2;
  print_r($result); // Output: Array ( [a] => apple [b] => banana [c] => cherry [d] => date )
  echo "<br>";

  // Equality (==)
  $array3 = array("b" => "banana", "a" => "apple");
  var_dump($array1 == $array3); // true
  echo "<br>";

  // Identity (===)
  var_dump($array1 === $array3); // false
  echo "<br>";

  // Inequality (!=)
  var_dump($array1 != $array2); // true
  echo "<br>";

  // Non-identity (!==)
  var_dump($array1 !== $array3); // true
  echo "<br>";
  echo "<br>";

  $a = array("Blue", "Red", "Green", "Yellow");
  $b = array("Orange", "Brown", "Purple", "Indigo");
  $d = array("Blue", "Red", "Green", "Yellow");
  $c = $a + $b; // Union of $a and $b
  print_r($c); // Output: Array ( [0] => Blue [1] => Red [2] => Green [3] => Yellow )
  echo "<br>";
  echo $c;
  echo "<br>";
  echo "<br>";
  var_dump($a == $d); // true, because $a and $d have the same key-value pairs
  echo "<br>";
  var_dump($a === $d); // true, because $a and $d have the same key-value pairs in the same order
  echo "<br>";
  var_dump($a != $b); // true, because $a and $b do not have the same key-value pairs
  echo "<br>";

  var_dump($a !== $b); // true, because $a and $b do not have the same key-value pairs in the same order
  echo "<br>";
  echo "<br>";
  
  var_dump($a === $b); // false because 
  echo "<br>";


 
  if(isset($_GET['n1'])){
    $n1 = $_GET['n1'];
    $n2 = $_GET['n2'];

    if ($n1 == $n2){
      echo "True";
    } else {
      echo "False";
    }
  }

  

  ?>




</body>

</html>