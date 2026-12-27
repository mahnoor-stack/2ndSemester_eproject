<?php
include "connection.php";

if (isset($_POST['add_test'])) {
    $product_code = $_POST['product_code'];
    $testing_code = $_POST['testing_code'];
    $revision = $_POST['revision'];
    $product_name = $_POST['product_name'];
    $type = $_POST['type'];
    $criteria = $_POST['criteria'];
    $test_status = "pending";
    $tested_by = $_POST['tested_by'];
    $date = date('Y-m-d');


    $query = "INSERT INTO `testingdata`(
`product_code`, `testing_code` , `revision`, `product_name`, `type`, `criteria`, `test_status`,`tested_by`,`date_added`)
 VALUES (
 '$product_code','$testing_code','$revision','$product_name','$type','$criteria','$test_status','$tested_by','$date')";

    $data = mysqli_query($conn, $query);


    if ($data) {
        $roll_number = $conn->insert_id;
        // echo "ROLL NUMBER: " . $roll_number;
        $testing_id = $product_code .
            str_pad($revision, 2, "0", STR_PAD_LEFT) .
            $testing_code .
            str_pad($roll_number, 5, "0", STR_PAD_LEFT);

        $conn->query("UPDATE testingdata SET testing_id = '$testing_id' WHERE roll_number = $roll_number");


        // $roll_number = $conn->insert_id;
        // echo "ROLL NUMBER: " . $roll_number;
        $product_id = $product_code .
            str_pad($revision, 2, "0", STR_PAD_LEFT) .
            str_pad($roll_number, 5, "0", STR_PAD_LEFT);

        $conn->query("UPDATE testingdata SET product_id = '$product_id' WHERE roll_number = $roll_number");



        echo '<script>alert("Data Inserted")</script>';
        // exit();
    } else {
        echo mysqli_error($conn);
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
    <label>Testing Code</label>
    <select name="testing_code" required>
        <option value="VT">VT - Visual Testing</option>
        <option value="ET">ET - Electrical Testing</option>
        <option value="ST">ST - Safety Testing</option>
        <option value="DT">DT - Durability Testing</option>
        <option value="IT">IT - Insulation Testing</option>
        <option value="FT">FT - Functionality Testing</option>
        <option value="ENV">ENV - Environmental Testing</option>
    </select><br>
    <label>Revision</label>
    <input type="number" name="revision" required><br>
    <label>Product Name</label>
    <input type="text" name="product_name" required><br>
    <label>Test Type</label>
    <input type="text" name="type" required><br>
    <label>Criteria</label>
    <input type="text" name="criteria" required><br>
    <label>Tested By</label>
    <input type="text" name="tested_by" required><br>
    <button type="submit" name="add_test">Add Testing Details</button>
</form>