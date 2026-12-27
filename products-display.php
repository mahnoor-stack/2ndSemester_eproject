<?php
session_start();

$backlink = "#";

if (isset($_SESSION["role"])) {
    if ($_SESSION["role"] === 'admin') {
        $backlink = 'admin-panel.php';
    } elseif ($_SESSION['role'] === 'tester') {
        $backlink = 'tester-panel.php';
    }

    // echo "ROLE: " . $_SESSION['role'];
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="admin-panel.css">
    <link rel="stylesheet" href="display-details.css">
</head>

<body>

    <main>

        <a href="<?= $backlink ?>" class="back-btn"><i class="fa-solid fa-arrow-left"></i></a>

        <div class="recent_record">

            <h2 class="form-heading">Products List Details </h2>

            <table>
                <thead>
                    <tr>
                        <th>Product ID</th>
                        <th>Product Code</th>
                        <th>Revision</th>
                        <th>Manufacturing No</th>
                        <th>Product Name</th>
                        <th>Category</th>
                        <th>Quantity</th>
                        <!-- <th>Status</th> -->
                        <th>Assigned Tester</th>
                        <th>Date</th>
                        <th>Action</th>

                    </tr>
                </thead>

                <tbody>

                    <?php
                    include "connection.php";
                    $query = "SELECT * FROM productsdata";

                    $data = mysqli_query($conn, $query);

                    while ($result = mysqli_fetch_assoc($data)) { ?>

                        <tr>
                            <td><?php echo $result["product_id"] ?></td>
                            <td><?php echo $result["product_code"] ?></td>
                            <td><?php echo $result["revision"] ?></td>
                            <td><?php echo $result["serial_number"] ?></td>
                            <td><?php echo $result["product_name"] ?></td>
                            <td><?php echo $result["category"] ?></td>
                            <td><?php echo $result["quantity"] ?></td>
                            <!-- <td><?php //echo $result["status"] 
                                        ?></td> -->
                            <td><?php echo $result["assigned_tester"] ?></td>
                            <td><?php echo $result["date_added"] ?></td>
                            <td>
                                <a href="products-edit.php?serial_number=<?php echo $result["serial_number"]; ?>" class="action-btn edit-btn">
                                    <h3>Edit</h3>
                                </a>

                                <a href="products-delete.php?serial_number=<?php echo $result["serial_number"]; ?>" class="action-btn delete-btn">
                                    <h3>Delete</h3>
                                </a>
                            </td>

                        </tr>
                        <?php } ?>
                </tbody>
            


            </table>
        </div>
    </main>


</body>

</html>