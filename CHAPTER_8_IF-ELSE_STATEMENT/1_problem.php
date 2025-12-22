<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PROBLEM 1</title>
</head>

<body>


  <?php 

$mark = 30;

  if($mark > 60){
    echo "Congratulations";
  } else {
    echo "Failed the course";
  }

  echo "<br>";
  echo "<br>";
  // 

  $age = 18;

  if ($age <= 18){
    echo "The child is a minor";

  }else {
    echo "The child is not a minor but adult";
  }

  echo "<br>";

  $studentScore = 60;

  $passScore ($studentScore <= 60) ? "Student Passed" : "Student Failed";
  echo " The student = ".$passScore;
  
  
  ?>

</body>

</html>