<?php


if(isset($_POST["submit"])){
    $number= $_POST["number"];
    function isPrime($n){
        if($n < 2){
            return false;
        };
        for($i=2; $i< $n; $i++){
            if($n % $i ==0){
                return false;
            }
        }
        return true;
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
    <form action="" method="post">
        <label for="number">Enter Digit</label>
        <input type="number" name="number" id="number">
         <br><br>

         <input type="submit" name="submit">

    </form>
</body>
</html>