<?php

include "connection.php";

$roll_number = $_GET['roll_number'];

$query = "DELETE FROM testingdata WHERE roll_number = $roll_number";
$data = mysqli_query($conn,$query);

 if($data){
    header("Location: test-display.php");
 }
else{
    echo "Product is not deleted....";
}




?>