<?php
session_start();

if (!isset($_SESSION['email'])) {   // Checks if the session variable $_SESSION['email'] is NOT set
  header("Location: login.php"); //If user is not logged in: Redirect them to login.php    

  exit(); //exit(); stops the script so nothing else runs
}

$name = $_SESSION['name']; // take that name stored from session and make local ariable



?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
  <link rel="stylesheet" href="admin-panel.css">
  <link rel="stylesheet" href="product.css">

</head>

<body>
  <!-- container start -->
  <div class="container">
    <!-- aside section start -->
    <aside>
      <div class="top"> <!-- top start -->
        <div class="logo"> <!-- logo start -->
          <a href="admin-panel.php">
            <h2>The <span class="danger">SRS</span> Lab</h2>
          </a>
        </div> <!-- logo end -->
        <div class="close" id="close_bar">
          <i class="fa-solid fa-xmark fa-2x"></i>
        </div>
      </div> <!-- top end -->

      <div class="sidebar">
        <a href="#" id="showDashboard">
          <i class="fa-solid fa-chart-line"></i>
          <h3>Dashboard</h3>
        </a>
        <a href="#" class="active" id="showProducts">
          <i class="fa-solid fa-box"></i>
          <h3>Products</h3>
        </a>
        <a href="#" id="showAddProducts">
          <!-- <i class="fa-solid fa-plus"></i> -->
          <i class="fa-solid fa-square-arrow-up-right"></i>
          <h3>Send Product</h3>
        </a>
        <a href="#" id="showTests">
          <i class="fa-solid fa-vials"></i>
          <h3>Testing Management</h3>
        </a>
        <!-- <a href="#" id="showAddtest">
          <i class="fa-solid fa-plus"></i>
          <h3>Add Test</h3> -->
        </a>
        <a href="#" id="showAdv-Srch">
          <i class="fa-solid fa-magnifying-glass"></i>
          <h3>Advanced Search</h3>
        </a>

        <a href="logout.php">
          <i class="fa-solid fa-right-from-bracket"></i>
          <h3>Logout</h3>
        </a>

        <!-- Sections -->
        <!-- <div id="dashboardSection">
    <h1>Welcome to Dashboard</h1>
</div> -->

      </div>

    </aside>


    <!-- aside section end -->



    <!-- main section start -->
    <main>
      <section id="dashboardSection"> <!-- dashboardSection start -->
        <h1>Dashboard</h1>

        <div class="date">
          <input type="date">
        </div>


        <?php
        include "connection.php";

        //Under test      
        $underTestQuery = "SELECT COUNT(*) as total FROM productsdata WHERE DATE(date_added) BETWEEN CURDATE() - INTERVAL 7 DAY AND CURDATE()";
        $underTestResult = mysqli_fetch_assoc(mysqli_query($conn, $underTestQuery));
        $underTestCount = $underTestResult['total'];

        //passed test
        $passedQuery = "SELECT COUNT(*) as total FROM testingdata WHERE test_status = 'Approved by CPRI' AND DATE(date_added) BETWEEN CURDATE() - INTERVAL 7 DAY AND CURDATE()";
        $passedResult = mysqli_fetch_assoc(mysqli_query($conn, $passedQuery));
        $passedCount = $passedResult['total'];

        //failed test
        $failedQuery = "SELECT COUNT(*) as total FROM testingdata WHERE test_status = 'Rejected by CPRI' AND DATE(date_added) BETWEEN CURDATE() - INTERVAL 7 DAY AND CURDATE()";
        $failedResult = mysqli_fetch_assoc(mysqli_query($conn, $failedQuery));
        $failedCount = $failedResult['total'];


        ?>


        <!-- insights start -->
        <div class="insights">
          <!-- testing start -->
          <div class="tests">
            <i class="fa-solid fa-vial"></i>
            <div class="middle">
              <div class="left">
                <h3>Total Products</h3>
                <h1><?= $underTestCount ?> Products</h1>
              </div>
              <div class="progress">
                <svg>
                  <!-- <circle r="30" cy="40" cx="40"></circle> -->
                </svg>
                <!-- <div class="number">50%</div> -->
              </div>
            </div>
            <small>Last Week</small>
          </div>
          <!-- testing end -->

          <!-- Passed start -->
          <div class="passed">
            <i class="fa-solid fa-circle-check"></i>
            <div class="middle">
              <div class="left">
                <h3>Passed Products</h3>
                <h1><?php echo $passedCount ?> Products</h1>
              </div>
              <div class="progress">
                <svg>
                  <!-- <circle r="30" cy="40" cx="40"></circle> -->
                </svg>
                <!-- <div class="number">70%</div> -->
              </div>
            </div>
            <small>Last Week</small>

          </div>
          <!-- Passed end -->

          <!-- Failed start -->
          <div class="failed">
            <i class="fa-solid fa-circle-xmark"></i>
            <div class="middle">
              <div class="left">
                <h3>Failed Products</h3>
                <h1><?= $failedCount ?> Products</h1>
              </div>
              <div class="progress">
                <svg>
                  <!-- <circle r="30" cy="40" cx="40"></circle> -->
                </svg>
                <!-- <div class="number">20%</div> -->
              </div>
            </div>
            <small>Last week</small>
          </div>
          <!-- Failed end -->

        </div>
        <!-- insights end -->

        <!-- recent record start -->
        <div class="recent_record">
          <h1>Recent Records</h1>
          <table>
            <thead>
              <tr>
                <th>Product ID</th>
                <!-- <th>Test Type</th> -->
                <th>Test ID</th>
                <th>Status</th>
                <th>Tested By</th>
                <th>Date</th>
              </tr>
            </thead>
            <tbody>

              <?php

              include "connection.php";
              // $query = "SELECT * FROM test";
              $query = "SELECT * FROM testingdata ORDER BY roll_number DESC LIMIT 4";

              $data = mysqli_query($conn, $query);
              if (!$data) {
    // This will print the exact SQL database error on your screen
    die("Database Query Failed: " . mysqli_error($conn)); 
}

              while ($result = mysqli_fetch_assoc($data)) { ?>
                <tr>

                  <td><?php echo $result["product_id"] ?></td>
                  <td><?php echo $result["testing_id"] ?></td>

                  <!-- to apply colors red/green -->

                  <td class="<?php
                              if ($result["test_status"] == 'Approved by CPRI') echo 'status-approved';
                              else if ($result["test_status"] == 'Rejected by CPRI') echo 'status-rejected';
                              else echo 'status-pending';
                              ?>">
                    <?php echo $result["test_status"] ?>
                  </td>
                  <td><?php echo $result["tested_by"] ?></td>
                  <td><?php echo $result["date_added"] ?></td>
                  <td>


                  <?php } ?>
            </tbody>
          </table>
          <a onclick="ViewAll()" class="btn">View All</a>
        </div>
        <!-- recent record end -->

      </section> <!-- dashboardSection end -->


      <!-- productSection start -->
      <section id="productsSection" style="display:none;">
        <h1>Products</h1>

        <!-- <div class="products-header">
        <button class="addProductBtn"  id="addProdid" style="display: inline-block;" >ADD PRODUCT</button>
    
        <button class="addProductBtn" type="button" id="backToListBtn" onclick="showProductList()" style="display: none;">Back to Product List</button>

        </div> -->

        <!-- Product Table start -->

        <div class="recent_record">
          <h2>Products List</h2>

          <table>
            <thead>
              <tr>
                <th>Product ID</th>
                <th>Product Code</th>
                <!-- <th>Revision</th> -->
                <!-- <th>Manufacturing No</th> -->
                <th>Product Name</th>
                <!-- <th>Category</th> -->
                <th>Quantity</th>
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
                  <td><?php echo $result["product_id"]; ?></td>
                  <td><?php echo $result["product_code"]; ?></td>
                  <!-- <td><?php //echo $result["revision"];
                            ?></td> -->
                  <!-- <td><?php //echo $result["serial_number"]; 
                            ?></td> -->
                  <td><?php echo $result["product_name"]; ?></td>
                  <!-- <td><?php //echo $result["category"] 
                            ?></td> -->
                  <td><?php echo $result["quantity"]; ?></td>
                  <td><?php echo $result["date_added"]; ?></td>

                  <td>
                    <a href="products-display.php?serial_number=<?php echo $result["serial_number"]; ?>">
                      <h3>View Details</h3>
                    </a>
                  </td>
                </tr>
              <?php } ?>
            </tbody>

          </table>
        </div>


        <!-- Product Table end -->

      </section> <!-- productSection end -->


      <!-- testingSection start -->
      <section id="testingSection" style="display:none;">
        <h1>Testing Management</h1>

        <!-- <div class="products-header">
          <button class="addProductBtn">ADD TEST</button>
        </div>        -->

        <!-- Testing Management Table Start -->

        <div class="recent_record">
          <h2>Testings List</h2>

          <table>
            <thead>
              <tr>
                <th>Testing ID</th>
                <th>Product ID</th>
                <!-- <th>Product Code</th> -->
                <!-- <th>Testing Code</th> -->
                <!-- <th>Revision</th> -->
                <!-- <th>Roll No.</th> -->
                <!-- <th>Product Name</th>   -->
                <th>Test Type</th>
                <!-- <th>Criteria</th> -->
                <th>Test Status</th>
                <!-- <th>Tested By</th> -->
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
                  <!-- <td><?php //echo $result["product_code"] 
                            ?></td> -->
                  <!-- <td><?php //echo $result["testing_code"] 
                            ?></td> -->
                  <!-- <td><?php //echo $result["revision"] 
                            ?></td> -->
                  <!-- <td><?php //echo $result["roll_number"] 
                            ?></td> -->
                  <!-- <td><?php //echo $result["product_name"] 
                            ?></td> -->
                  <td><?php echo $result["type"] ?></td>
                  <!-- <td><?php //echo $result["criteria"] 
                            ?></td> -->

                  <!-- to apply colors red/green -->
                  <td class="<?php
                              if ($result["test_status"] == 'Approved by CPRI') echo 'status-approved';
                              else if ($result["test_status"] == 'Rejected by CPRI') echo 'status-rejected';
                              else echo 'status-pending';
                              ?>">
                    <?php echo $result["test_status"] ?>
                    <!-- <td><?php //echo $result["tested_by"] 
                              ?></td> -->
                  <td><?php echo $result["date_added"] ?></td>

                  <td>
                    <a href="test-display.php?roll_number=<?php echo $result["roll_number"]; ?>">
                      <h3> View Details </h3>
                    </a>
                  </td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>


        <!-- Testing Management Table end -->

      </section> <!-- testingSection end -->


      <!-- add-productSection start -->
      <section id="addProductsSection" style="display:none;">
        <h1>Send Products for Testing</h1>

        <div class="style-products">

          <?php

          include "connection.php";

          $query = "SELECT * FROM  productsdata";


          if (isset($_POST['add_product'])) {
            $product_code = $_POST['product_code'];
            $revision = $_POST['revision'];
            $product_name = $_POST['product_name'];
            $category = $_POST['category'];
            $quantity = $_POST['quantity'];
            // $status = '';
            $date = date('Y-m-d');
            $assigned_tester = $_POST['assigned_tester'];


            $query = "INSERT INTO `productsdata`(
            `product_code`, `revision`, `product_name`, `category`, `quantity`, `date_added`, `assigned_tester`)
            VALUES (
            '$product_code','$revision','$product_name','$category','$quantity','$date' ,'$assigned_tester')";

            $data = mysqli_query($conn, $query);


            $serial_number = $conn->insert_id;
            $product_id = $product_code .
              str_pad($revision, 2, "0", STR_PAD_LEFT) .
              str_pad($serial_number, 5, "0", STR_PAD_LEFT);

            $conn->query("UPDATE productsdata SET product_id = '$product_id', serial_number = $serial_number WHERE serial_number = $serial_number");

            if ($data) {
              echo '<script>alert("Product Successfully sent for testing...")</script>';
            } else {
              echo '<script>alert("Data Insertion Failed")</script>';
            }
          }

          ?>

          <!-- add product form start -->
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
            </select>
            <label>Revision</label>
            <input type="number" name="revision" placeholder="e.g, 01 ,02 ,03" required><br>
            <label>Product Name</label>
            <input type="text" name="product_name" required><br>
            <label>Category</label>
            <select name="category">
              <option value="">-- Select Category --</option>
              <option value="Electrical">Electrical</option>
              <option value="Electronic">Electronic</option>

            </select>
            <label>Quantity</label>
            <input type="number" name="quantity" required><br>
            <label>Assign to Tester</label>
            <select name="assigned_tester" required>
              <option disabled selected>-- Select Tester --</option>

              <?php

              include "connection.php";

              $query = "SELECT tester_id, name  FROM login_register WHERE role='tester'";
              $testerQuery = mysqli_query($conn, $query);

              while ($tester = mysqli_fetch_assoc($testerQuery)) {
                echo "<option value = '{$tester['tester_id']}'> {$tester['name']} </option> ";
              }

              ?>

            </select><br>
            <button type="submit" name="add_product">Send</button>
          </form>

          <!-- add product form end -->


      </section> <!-- addproductSection end -->



      <!-- addtestSection start -->
      <section id="addtestSection" style="display:none;">
        <h1>Add Test</h1>

      </section> <!--addtestSection end -->

      <section id="Advanced-SearchSection" style="display:none;">
        <!-- <h1>Advanced Search</h1> -->
        <!-- Advanced Search  Here -->

        <h1>Product Search</h1>

        <form method="GET" action="">
          <input type="text" name="search" placeholder="Enter product ID or name"
            value="<?php echo $_GET['search'] ?? '' ?>">
          <button type="submit">Search</button>
        </form>

        <?php
        if (isset($_GET['search'])) {
          include "connection.php";

          $search = $_GET['search'];
          $query = "SELECT * FROM productsdata 
                 WHERE product_id LIKE '%$search%' 
                 OR product_name LIKE '%$search%'
                 LIMIT 20";

          $result = mysqli_query($conn, $query);

          if (mysqli_num_rows($result) > 0) {
            echo '<div class="recent_record">
            <h2>Search Results</h2>
            <table>
                <thead>
                    <tr>
                        <th>Product ID</th>
                        <th>Product Name</th>
                        <th>Date Added</th>
                        
                    </tr>
                </thead>
                <tbody>';
    
    while ($row = mysqli_fetch_assoc($result)) {
        echo '<tr>
                <td>'.$row['product_id'].'</td>
                <td>'.$row['product_name'].'</td>
                <td>'.$row['date_added'].'</td>
            
              </tr>';
    }
    
    echo '</tbody>
          </table>
          </div>';
          } else {
            echo "<p>No products found for '$search'</p>";
          }
        }
        ?>
      </section>



    </main>
    <!-- main section end -->


    <!-- right section start -->
    <div class="right">
      <!-- top start -->
      <div class="top">
        <button id="menu_bar">
          <i class="fa-solid fa-bars"></i>
        </button>
        <div class="theme-toggler">
          <i class="fa-solid fa-sun active"></i>
          <i class="fa-solid fa-moon"></i>
        </div>
        <div class="profile">
          <div class="info">
            <p><b><?php echo $_SESSION['name']; ?></b></p>
            <p>Admin</p>
            <small class="text-muted"></small>
          </div>
          <!-- <div class="profile-photo">
            <img src="images/b8.jpg" alt="">
          </div> -->
        </div>
      </div> <!-- top end -->

      <!-- recent updates start -->
      <div class="recent_updates">
        <h2>Testers</h2>
        <div class="updates">
          <div class="update">
            <div class="profile-photo">
              <i class="fa-solid fa-circle-user"></i>
            </div>
            <div class="message">
              <b>Aman Waseem</b>
              <p> ID : TST002</p>
            </div>
          </div>
          <div class="update">
            <div class="profile-photo">
              <i class="fa-solid fa-circle-user"></i>
            </div>
            <div class="message">
              <b>Ahmad Hassan</b>
              <p>ID : TST003</p>
            </div>
          </div>
          <div class="update">
            <div class="profile-photo">
              <i class="fa-solid fa-circle-user"></i>
            </div>
            <div class="message">
              <b>Atif Aslam</b>
              <p>ID : TST004 </p>
            </div>
          </div>
        </div>

      </div> <!-- recent  updates end -->

      <!-- Testing Analytics start -->
      <div class="test_analytics">
        <h2>Testing Analytics</h2>
        <div class="analytics">
          <div class="icon">
            <i class="fa-solid fa-vial"></i>
          </div>
          <div class="right_text">
            <div class="info">
              <h3>Total Tests</h3>
              <small class="text-muted">↑ This Week</small>
            </div>
            <!-- <p>365</p> -->
            <h3>132</h3>
          </div>
        </div>
        <div class="analytics">
          <div class="icon">
            <i class="fa-solid fa-truck"></i>
          </div>
          <div class="right_text">
            <div class="info">
              <h3>Tests Sent to CPRI</h3>
              <small class="text-muted">↑ In Last 24 Hours</small>
            </div>
            <!-- <p>365</p> -->
            <h3>108</h3>
          </div>
        </div>
        <div class="analytics">
          <div class="icon">
            <i class="fa-solid fa-thumbs-up"></i>
          </div>
          <div class="right_text">
            <div class="info">
              <h3> Products Cleared for Market</h3>
              <small class="text-muted">↑ Last 24 Hours</small>
            </div>
            <!-- <p>365</p> -->
            <h3>24</h3>
          </div>
        </div>

        <!-- <div class="items add_products">
          <div>
            <i class="fa-solid fa-plus"></i>
          </div>
        </div> -->

      </div>
      <!-- Testing Analytics end -->



    </div>
    <!-- right section end -->


  </div> <!-- container end -->


  <!-- 
    | Existing Area           | Lab Automation Replacement                            |
| ----------------------- | ----------------------------------------------------- |
| Total Sales Cards       | Total Tests, Tests Passed, Tests Failed               |
| Recent Updates          | Lab team activity (Tests conducted, status updates)   |
| Recent Orders Table     | Product Testing Table (Product, Batch, Stage, Status) |
| Sales Analytics (right) | Quick Test Stats (Daily Tests, Market cleard, CPRI status) | -->


  <script src="admin-panel.js"></script>

</body>

</html>