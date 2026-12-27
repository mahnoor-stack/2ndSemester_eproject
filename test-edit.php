<?php

include "connection.php";

$roll_number = $_GET['roll_number'];

$query = "SELECT * FROM testingdata WHERE roll_number = $roll_number";

if (empty($roll_number)) {
    die("Roll Number not provided.");
}

$data = mysqli_query($conn,$query);
$result = mysqli_fetch_assoc($data);
// echo $query;

 
if(isset($_POST['update'])){

    $product_code = $_POST['product_code'];
    $testing_code = $_POST['testing_code'];
    $revision = $_POST['revision'];
    $product_name = $_POST['product_name'];
    $type = $_POST['type'];
    $criteria =$_POST['criteria'];
    $test_status = "pending";
    $tested_by =$_POST['tested_by'];
    

    $product_id = $product_code.
                  str_pad($revision,2,"0",STR_PAD_LEFT).                 
                  str_pad($roll_number, 5, "0", STR_PAD_LEFT);

    $testing_id = $product_code .
                  str_pad($revision, 2, "0", STR_PAD_LEFT) .
                  $testing_code .
                  str_pad($roll_number, 5, "0", STR_PAD_LEFT);
      

    $updateQuery = "UPDATE testingdata SET 
     product_code = '$product_code',
     testing_code = '$testing_code',
     revision = '$revision',
     product_name = '$product_name',
     type = '$type',
     criteria = '$criteria',
     test_status = '$test_status',
     tested_by= '$tested_by',
     product_id = '$product_id',
     testing_id = '$testing_id'
    WHERE roll_number = $roll_number";

    $updateData = mysqli_query($conn,$updateQuery);

    if($updateData){
        header("Location: test-display.php");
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
            <label>Testing Code</label>        
        <select name="testing_code"  required>
                <option value="VT" <?php if ($result['testing_code'] == 'VT') echo 'selected'; ?> >VT - Visual Testing</option>
                <option value="ET" <?php if ($result['testing_code'] == 'ET') echo 'selected'; ?> >ET - Electrical Testing</option>
                <option value="ST" <?php if ($result['testing_code'] == 'ST') echo 'selected'; ?> >ST - Safety Testing</option>
                <option value="DT" <?php if ($result['testing_code'] == 'DT') echo 'selected'; ?> >DT - Durability Testing</option>
                <option value="IT" <?php if ($result['testing_code'] == 'IT') echo 'selected'; ?> >IT - Insulation Testing</option>
                <option value="FT" <?php if ($result['testing_code'] == 'FT') echo 'selected'; ?> >FT - Functionality Testing</option>
                <option value="ENV" <?php if ($result['testing_code'] == 'ENV') echo 'selected'; ?> >ENV - Environmental Testing</option>
            </select><br>
        <label>Revision</label>
        <input type="number" name="revision" value="<?php echo $result["revision"]; ?>"  required><br>        
        <label>Product Name</label>
        <input type="text" name="product_name" value="<?php echo $result["product_name"]; ?>" required><br>
        <label>Test Type</label>
        <input type="text" name="type" value="<?php echo $result["type"]; ?>" required><br>        
        <label>Criteria</label>
        <input type="text" name="criteria" value="<?php echo $result["criteria"]; ?>" required><br>        
        <label>Tested By</label>
        <input type="text" name="tested_by" value="<?php echo $result["tested_by"]; ?>" required><br>
        <button type="submit" name="update">Update Form</button> 
    </form>


</body>
</html>

