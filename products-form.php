<?php

include "connection.php";

if(isset($_POST['add_product'])){
$product_code = $_POST['product_code'];
$revision = $_POST['revision'];
$product_name = $_POST['product_name'];
$category = $_POST['category'];
$quantity =$_POST['quantity'];
$status = "pending";
$date = date('Y-m-d');


$query = "INSERT INTO `productsdata`(
`product_code`, `revision`, `product_name`, `category`, `quantity`, `status`,`date_added`)
 VALUES (
 '$product_code','$revision','$product_name','$category','$quantity','$status','$date')";
 
$data = mysqli_query($conn,$query);


$serial_number = $conn->insert_id;
$product_id = $product_code.
            str_pad($revision,2,"0",STR_PAD_LEFT).
            str_pad($serial_number,5,"0",STR_PAD_LEFT);

    $conn->query( "UPDATE productsdata SET product_id = '$product_id', serial_number = $serial_number WHERE serial_number = $serial_number");

if ($data) {     
    echo '<script>alert("Product Successfully sent for testing...")</script>';
} else {
    echo '<script>alert("Data Insertion Failed")</script>';
}

}    

?>


    <form action="" method="POST"> 
        <label>Product Code</label>        
        <select name="product_code" required>
                <option value="SWG">SWG - Switch Gear</option>
                <option value="FUS">FUS - Fuses</option>
                <option value="CAP">CAP - Capacitors</option>
                <option value="RES">RES - Resistors</option>
                <option value="CIR">CIR - Circuit Breakers</option>
                <option value="SEN">SEN - Sensors</option>
                <option value="IND">IND - Inductors</option>
                <option value="PCB">PCB - Circuit Boards</option>
            </select><br>
        <label>Revision</label>
        <input type="number" name="revision" required><br>        
        <label>Product Name</label>
        <input type="text" name="product_name" required><br>
        <label>Category</label>
        <select name="category">
              <option value="">-- Select Category --</option>
              <option value="Electrical">Electrical</option> <!-- If the product delivers or controls power → Electrical -->
              <option value="Electronic">Electronic</option> <!-- If it processes signals or controls devices → Electronic -->               
            </select>   
        <label>Quantity</label>
        <input type="number" name="quantity" required><br>
        <button type="submit" name="add_product">Add Product</button>        
    </form>


