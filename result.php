<?php 
  if(isset($_POST['submit'])){

  $number =(float)$_POST['number'];

  if($number>=80 && $number<=100){
    $result = "A+";

  }elseif($number >= 70 && $number <= 80){
    $result = "A";

  }elseif($number >= 60 && $number <= 70){
    $result = "A-";

  }elseif($number >= 50 && $number <= 60){
    $result = "B";

  }else{
     
      $result ="fail";
  }

  }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div><label for="name">name</label>
   <input type="text" name="" id="name">
</div>
   
<div>
    <label for="number">number</label>
    <input type="number" name="number" id="number" placeholder="enter marks" required>
</div>

<input type="submit">

</body>
</html>