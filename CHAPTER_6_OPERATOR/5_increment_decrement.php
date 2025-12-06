<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Increment and Decrement Operator</title>
</head>

<body>

  <?php
    /**
     * 
     * Increment and Decrement operators are used to increase or decrease 
     * the value of a variable by 1.
     * The increment operator (++) adds 1 to the variable's value,
     * while the decrement operator (--) subtracts 1 from the variable's value.
     * 
     * Use cases:
     * 1. Looping: They are commonly used in loops to control the iteration count
     * 2. Counters: They can be used to maintain counters in various scenarios
     * 3. Array Indexing: They can be used to traverse arrays by incrementing or decrementing the index
     * 4. Simplifying Code: They provide a concise way to modify variable values without
     *   needing to write additional arithmetic expressions.
     * 5. Readability: They can enhance code readability by clearly indicating the intention
     *   of incrementing or decrementing a value.
     * 
     * ? Increment Operator (++)
     * 1. Pre-increment: ++$var (increments the value before using it in an expression)
     * 2. Post-increment: $var++ (uses the current value in an expression, then increments it)
     * ? Decrement Operator (--)
     * 1. Pre-decrement: --$var (decrements the value before using
     *   it in an expression)
     * 2. Post-decrement: $var-- (uses the current value in an expression, then decrements it)
     *
     * 
     
    */

    $a = 10;
    echo ++$a; // Pre-increment: Increments to 11, then outputs 11
    echo "<br>";

    $b = 10;
    echo $b++; // Post-increment: Outputs 10, then increments to 11
    echo "<br>";
    echo $b; // Outputs 11
    echo "<br>";
    echo "<br>";

    echo "Decrement Operator Examples:";
    echo "<br>";

    $c = 10;
    echo --$c; // Pre-decrement: Decrements to 9, then outputs 9
    echo "<br>";
    $d = 10;
    echo $d--; // Post-decrement: Outputs 10, then decrements to 9
    echo "<br>";
    echo $d;
  
  
  
  
  ?>

</body>

</html>