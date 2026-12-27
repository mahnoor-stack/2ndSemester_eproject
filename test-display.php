    <?php
    session_start();

    // echo "ROLE: " . $_SESSION['role'];


    $backlink = "#";

    if (isset($_SESSION["role"])) {
        if ($_SESSION["role"] === 'admin') {
            $backlink = 'admin-panel.php';
        } elseif ($_SESSION['role'] === 'tester') {
            $backlink = 'tester-panel.php';
        }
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
                <h1 class="form-heading">Testings List Details</h1>

                <table>
                    <thead>
                        <tr>
                            <th>Testing ID</th>
                            <th>Product ID</th>
                            <th>Product Code</th>
                            <th>Testing Code</th>
                            <th>Revision</th>
                            <th>Roll No.</th>
                            <th>Product Name</th>
                            <th>Test Type</th>
                            <th>Criteria</th>
                            <th>Test Status</th>
                            <th>Tested By</th>
                            <th>Date</th>
                            <th>Action</th>

                        </tr>
                    </thead>


                    <tbody>

                        <?php
                        include "connection.php";
                        $query = "SELECT * FROM  testingdata";

                        $data = mysqli_query($conn, $query);

                        while ($result = mysqli_fetch_assoc($data)) { ?>
                            <tr>
                                <td><?php echo $result["testing_id"] ?></td>
                                <td><?php echo $result["product_id"] ?></td>
                                <td><?php echo $result["product_code"] ?></td>
                                <td><?php echo $result["testing_code"] ?></td>
                                <td><?php echo $result["revision"] ?></td>
                                <td><?php echo $result["roll_number"] ?></td>
                                <td><?php echo $result["product_name"] ?></td>
                                <td><?php echo $result["type"] ?></td>
                                <td><?php echo $result["criteria"] ?></td>

                                <!-- to apply colors red/green -->
                                <td class="<?php
                                            if ($result["test_status"] == 'Approved by CPRI') echo 'status-approved';
                                            else if ($result["test_status"] == 'Rejected by CPRI') echo 'status-rejected';
                                            else echo 'status-pending';
                                            ?>">
                                    <?php echo $result["test_status"] ?>
                                <td><?php echo $result["tested_by"] ?></td>
                                <td><?php echo $result["date_added"] ?></td>
                                <td>
                                    <a href="test-edit.php?roll_number=<?php echo $result["roll_number"]; ?>" class="action-btn edit-btn">
                                        <h3>Edit</h3>
                                    </a>
                                    <a href="test-delete.php?roll_number=<?php echo $result["roll_number"]; ?>" class="action-btn delete-btn">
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