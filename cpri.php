<?php
session_start();

// logout url
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}


include "connection.php";

if (isset($_POST['approve'])) {
    $testing_id = $_POST['testing_id'];
    $comment = $_POST['cpri_comment'];

    $query = "UPDATE testingdata SET test_status = 'Approved by CPRI', cpri_comment = '$comment' WHERE testing_id = '$testing_id'";
    mysqli_query($conn, $query);
}

if (isset($_POST['reject'])) {
    $testing_id = $_POST['testing_id'];
    $comment = $_POST['cpri_comment'];

    $query = "UPDATE testingdata SET test_status = 'Rejected by CPRI', cpri_comment = '$comment' WHERE testing_id = '$testing_id'";
    mysqli_query($conn, $query);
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
    <link rel="stylesheet" href="cpri.css">

</head>

<body>

    <main>
        <div class="cpri-topbar">
            <a href="logout.php" class="logout-btn">
                <i class="fa-solid fa-right-from-bracket"></i>
                <span>Logout</span>
            </a>
        </div>


        <div class="recent_record">
            <h1 class="form-heading">CPRI Management System</h1>

            <table>
                <thead>
                    <tr>
                        <th>Testing ID</th>
                        <th>Product Name</th>
                        <th>Test Type</th>
                        <th>Criteria</th>
                        <th>Tester</th>
                        <th>Test Status</th>
                        <th>Date</th>
                        <th>Comment</th>
                        <th>Approval</th>



                    </tr>
                </thead>

        </div>
        <tbody>

            <?php
            include "connection.php";
            // $query = "SELECT * FROM testingdata WHERE test_status = 'Sent to CPRI'";
            // Temporary query to see if ANY data exists in the table
            $query = "SELECT * FROM testingdata";

            $data = mysqli_query($conn, $query);

            while ($result = mysqli_fetch_assoc($data)) { ?>
                <tr>

                    <form action="" method="POST">

                        <td><?php echo $result["testing_id"] ?></td>
                        <td><?php echo $result["product_name"] ?></td>
                        <td><?php echo $result["type"] ?></td>
                        <td><?php echo $result["criteria"] ?></td>
                        <td><?php echo $result["tested_by"] ?></td>
                        <td><?php echo $result["test_status"] ?></td>
                        <td><?php echo $result["date_added"] ?></td>

                        <td>
                            <input type="text" name="cpri_comment" placeholder="Add comment">
                            <input type="hidden" name="testing_id" value="<?php echo $result['testing_id']; ?>">
                        </td>

                        <td>
                            <button type="submit" name="approve" class="back-btn">✅ Approve</button>
                            <button type="submit" name="reject" class="back-btn">❌ Reject</button>
                        </td>

                    </form>

                </tr>

            <?php } ?>

        </tbody>
        </table>
    </main>


</body>

</html>