<!-- <?php
    // $number= "";
    // $result = "";
    // if(isset($_POST["submit"])){
         
    //    $number= $_POST["number"];

    //    $result=1;
    //     for($i=1; $i <= $number; $i++){
    //         $result = $result * $i;
    //     }
        //  echo $result;
    // }


// ?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="post">
    <label for="number">Name</label>
    <input type="number" name="number" id="number" required><br><br>

    <input type="submit" name="submit">
    </form>
    
</body>
</html> -->



<?php
$number = "";
$result = "";

if (isset($_POST["submit"])) {
    $number = $_POST["number"];

    $result = "1";

    for ($i = 1; $i <= $number; $i++) {
        $result = bcmul($result, (string)$i);
    }
}
?>

<form action="" method="post">
    <label for="number">Number</label>
    <input type="number" name="number" id="number" required>
    <input type="submit" name="submit" value="Calculate">
</form>

<?php
if ($result !== "") {
    echo "Factorial of $number is:<br>";
    echo $result;
}
?>