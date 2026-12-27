<?php

include "connection.php";

$serial_number = $_GET['serial_number'];

$query = "DELETE FROM productsdata WHERE serial_number = $serial_number";
$data = mysqli_query($conn,$query);

 if($data){
    header("Location: products-display.php");
 }
else{
    echo "Product is not deleted....";
}




?>