<?php

include "connection.php";

$serial_number = $_GET['serial_number'];

$query = "SELECT * FROM productsdata WHERE serial_number = $serial_number";
$data = mysqli_query($conn,$query);
$result = mysqli_fetch_assoc($data);
// echo $query;

 
if(isset($_POST['update'])){

    $product_code = $_POST['product_code'];
    $revision = $_POST['revision'];
    $product_name = $_POST['product_name'];
    $category = $_POST['category'];
    $quantity =$_POST['quantity'];
    $status = "pending";

    $product_id = $product_code.
    str_pad($revision,2,"0",STR_PAD_LEFT).       
    str_pad($serial_number, 5, "0", STR_PAD_LEFT);


    $updateQuery = "UPDATE productsdata SET 
     product_code = '$product_code',
     revision = '$revision',
     product_name = '$product_name',
     category = '$category',
     quantity = '$quantity',
     status= '$status' ,
     product_id = '$product_id'
    WHERE serial_number = $serial_number";

    $updateData = mysqli_query($conn,$updateQuery);

    if($updateData){
        header("Location: products-display.php");
        exit();
    }
    else {
        echo "Update Failed";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="product.css">
</head>
<body>


<h1 class="form-heading" >Update Form</h1>
<form action="" method="POST"> 
        <label>Product Code</label>
        <!-- <input type="number" name="product_code" value="<?php //echo $result["product_code"]; ?>" required><br> -->
        <select name="product_code" required>
        <option value="SWG" <?php if ($result['product_code'] == 'SWG') echo 'selected'; ?> >SWG - Switch Gear</option>
                <option value="FUS" <?php if ($result['product_code'] == 'FUS') echo 'selected'; ?> >FUS - Fuses</option>
                <option value="CAP" <?php if ($result['product_code'] == 'CAP') echo 'selected'; ?> >CAP - Capacitors</option>
                <option value="RES" <?php if ($result['product_code'] == 'RES') echo 'selected'; ?> >RES - Resistors</option>
                <option value="CIR" <?php if ($result['product_code'] == 'CIR') echo 'selected'; ?> >CIR - Circuit Breakers</option>
                <option value="SEN" <?php if ($result['product_code'] == 'SEN') echo 'selected'; ?> >SEN - Sensors</option>
                <option value="IND" <?php if ($result['product_code'] == 'IND') echo 'selected'; ?> >IND - Inductors</option>
                <option value="PCB" <?php if ($result['product_code'] == 'PCB') echo 'selected'; ?> >PCB - Circuit Boards</option>
            </select><br>
        <label>Revision</label>
        <input type="number" name="revision" value="<?php echo $result["revision"]; ?>" required><br>        
        <label>Product Name</label>
        <input type="text" name="product_name" value="<?php echo $result["product_name"]; ?>" required><br>
        <label>Category</label>
        <input type="text" name="category" value="<?php echo $result["category"]; ?>" required><br>        
        <label>Quantity</label>
        <input type="number" name="quantity" value="<?php echo $result["quantity"]; ?>" required><br>
        <button type="submit" name="update" >Update Product</button>        
    </form>


</body>
</html>
