  <?php
  session_start();

  if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
  }

  $name = $_SESSION['name'];

  $tester_id = $_SESSION['tester_id'];
  ?>

  <!DOCTYPE html>
  <html lang="en">

  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="tester-panel.css">
    <link rel="stylesheet" href="product.css">

  </head>

  <body>
    <!-- container start -->
    <div class="container">
      <!-- aside section start -->
      <aside>
        <div class="top"> <!-- top start -->
          <div class="logo"> <!-- logo start -->
            <a href="tester-panel.php">
              <h2>The <span class="danger">SRS</span> Lab</h2>
            </a>
          </div> <!-- logo end -->
          <div class="close" id="close_bar">
            <i class="fa-solid fa-xmark fa-2x"></i>
          </div>
        </div> <!-- top end -->

        <div class="sidebar">
          <a href="#" id="tester-showDashboard">
            <i class="fa-solid fa-chart-line"></i>
            <h3>Dashboard</h3>
          </a>
          <a href="#" class="active" id="tester-showProducts">
            <i class="fa-solid fa-box"></i>
            <h3>Products</h3>
          </a>
          <a href="#" id="tester-showTests">
            <i class="fa-solid fa-vials"></i>
            <h3>Testing Management</h3>
          </a>
          <a href="#" id="tester-showAddtest">
            <i class="fa-solid fa-plus"></i>
            <h3>Add Test</h3>
          </a>
          <a href="logout.php">
            <i class="fa-solid fa-right-from-bracket"></i>
            <h3>Logout</h3>
          </a>

        </div>

      </aside>


      <!-- aside section end -->



      <!-- main section start -->
      <main>
        <div id="tester-dashboardSection"> <!-- dashboardSection start -->
          <h1>Dashboard</h1>

          <div class="date">
            <input type="date">
          </div>



          <?php
          include "connection.php";
          // 1. New Products Added (Today)
          $newProductsQuery = "SELECT COUNT(*) AS total FROM productsdata WHERE assigned_tester= '$tester_id'";
          $newProductsResult = mysqli_fetch_assoc(mysqli_query($conn, $newProductsQuery));
          $newProducts = $newProductsResult['total'];

          // 2. Products in Testing (Sent to CPRI)
          $inTestingQuery = "SELECT COUNT(*) AS total FROM testingdata WHERE test_status = 'Sent to CPRI' AND tested_by = '$tester_id'";
          $inTestingResult = mysqli_fetch_assoc(mysqli_query($conn, $inTestingQuery));
          $inTesting = $inTestingResult['total'];

          // 3. Tested Products (Approved + Rejected)
          $testedQuery = "SELECT COUNT(*) AS total FROM testingdata WHERE test_status IN ('Approved by CPRI', 'Rejected by CPRI') AND tested_by = '$tester_id'" ;
          $testedResult = mysqli_fetch_assoc(mysqli_query($conn, $testedQuery));
          $tested = $testedResult['total'];
          ?>


          <!-- insights start -->
          <div class="insights">
            <!-- testing start -->
            <div class="tests">
              <i class="fa-solid fa-box"></i>
              <div class="middle">
                <div class="left">
                  <h3>New Products Added</h3>
                  <h1><?php echo $newProducts ?> Products</h1>
                </div>
                <div class="progress">
                  <svg>
                    <!-- <circle r="30" cy="40" cx="40"></circle> -->
                  </svg>
                  <!-- <div class="number">50%</div> -->
                </div>
              </div>
              <!-- <small>Last 24 Hours</small> -->
            </div>
            <!-- testing end -->

            <!-- Passed start -->
            <div class="in-testing">
              <i class="fa-solid fa-flask"></i>
              <div class="middle">
                <div class="left">
                  <h3>Products in Testing</h3>
                  <h1><?= $inTesting ?> Products</h1>
                </div>
                <div class="progress">
                  <svg>
                    <!-- <circle r="30" cy="40" cx="40"></circle> -->
                  </svg>
                  <!-- <div class="number">70%</div> -->
                </div>
              </div>
              <!-- <small>Last 24 Hours</small> -->
            </div>
            <!-- Passed end -->

            <!-- Failed start -->
            <div class="tested">
              <i class="fa-solid fa-clipboard-check"></i>
              <div class="middle">
                <div class="left">
                  <h3>Tested Products</h3>
                  <h1><?= $tested ?> Products</h1>
                </div>
                <div class="progress">
                  <svg>
                    <!-- <circle r="30" cy="40" cx="40"></circle> -->
                  </svg>
                  <!-- <div class="number">20%</div> -->
                </div>
              </div>
              <!-- <small>Last 24 Hours</small>-->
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
                  <th>Test ID</th>
                  <th>Status</th>
                  <th>Tester</th>
                  <th>Date</th>
                </tr>
              </thead>
              <tbody>
                <?php

                include "connection.php";
                // $query = "SELECT * FROM test";
                $query = "SELECT * FROM testingdata WHERE tested_by = '$tester_id' ORDER BY roll_number DESC LIMIT 4";


                $data = mysqli_query($conn, $query);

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
                  </tr>


                <?php } ?>
              </tbody>
            </table>
            <a onclick="ViewAll()" class="btn">View All</a>
          </div>
          <!-- recent record end -->

        </div> <!-- dashboardSection end -->



        <!-- tester-productsSection start -->
        <section id="tester-productsSection" style="display:none;">
          <h1>Products</h1>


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

          </div>
          <tbody>
            <tr>

              <?php
              include "connection.php";
              // $query = "SELECT * FROM productsdata";
              // Show only products assigned to THIS tester
              $query = "SELECT * FROM productsdata WHERE assigned_tester = '$tester_id'";
              $data = mysqli_query($conn, $query);

              while ($result = mysqli_fetch_assoc($data)) { ?>

                <td><?php echo $result["product_id"] ?></td>
                <td><?php echo $result["product_code"] ?></td>
                <!-- <td><?php //echo $result["revision"] 
                          ?></td> -->
                <!-- <td><?php //echo $result["serial_number"] 
                          ?></td> -->
                <td><?php echo $result["product_name"] ?></td>
                <!-- <td><?php //echo $result["category"] 
                          ?></td> -->
                <td><?php echo $result["quantity"] ?></td>
                <td><?php echo $result["date_added"] ?></td>

                <td>
                  <a href="tester-product-display.php?serial_number=<?php echo $result["serial_number"]; ?>">
                    <h3>View Details</h3>
                  </a>
                </td>

            </tr>
          <?php } ?>
          </tbody>

          </table>

          <!-- Product Table end -->

        </section> <!-- tester-productsSection end -->


        <!-- tester-testingSection start -->
        <section id="tester-testingSection" style="display:none;">
          <h1>Testing Management</h1>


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

          </div>
          <tbody>

            <?php
            include "connection.php";
            // $query = "SELECT * FROM  testingdata";                
            $testQuery = "SELECT * FROM testingdata WHERE tested_by = '$tester_id'";
            $data = mysqli_query($conn, $testQuery);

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
                  <a href="tester-test-display.php?roll_number=<?php echo $result["roll_number"]; ?>">
                    <h3> View Details </h3>
                  </a>
                </td>

                <!-- <td>
                  <a href="test-edit.php?roll_number=<?php //echo $result["roll_number"]; 
                                                      ?>">
                    <h3> Edit </h3>
                  </a>
                </td> -->

              </tr>

            <?php } ?>

          </tbody>
          </table>

          <!-- Testing Management Table end -->

        </section><!-- tester-testingSection end -->


        <!-- tester-addtestSection start -->
        <section id="tester-addtestSection" style="display:none;">
          <h1>Add Test</h1>
          <!-- add test form start -->

          <?php
          include "connection.php";
          $query = "SELECT * FROM  testingdata";


          if (isset($_POST['add_test'])) {
            $product_code = $_POST['product_code'];
            $testing_code = $_POST['testing_code'];
            $revision = $_POST['revision'];
            $product_name = $_POST['product_name'];
            $type = $_POST['type'];
            $criteria = $_POST['criteria'];
            $test_status = 'Sent to CPRI';
            // $tested_by = $_POST['tested_by'];
            $tested_by = $_SESSION['tester_id']; // safer, avoids form tampering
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



              echo '<script>alert("Sent to CPRI for Approval...")</script>';
              // exit();
            } else {
              echo mysqli_error($conn);
              echo '<script>alert("Sending failed!!")</script>';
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
            <input type="number" name="revision" placeholder="e.g, 01 ,02 ,03" required><br>
            <label>Product Name</label>
            <input type="text" name="product_name" required><br>
            <label>Test Type</label>
            <select name="type" required>
              <option value="">-- Select Test Type --</option>
              <option value="High Voltage Test">High Voltage Test</option>
              <option value="Continuity Check">Continuity Check</option>
              <option value="Insulation Resistance">Insulation Resistance</option>
              <option value="Functional Verification">Functional Verification</option>
              <option value="Tripping Time Test">Tripping Time Test</option>
              <option value="Capacitance Test">Capacitance Test</option>
              <option value="Resistance Value Test">Resistance Value Test</option>
              <option value="Inductance Value Test">Inductance Value Test</option>
              <option value="Leakage Current Test">Leakage Current Test</option>
              <option value="Response Time Test">Response Time Test</option>
              <option value="Accuracy Calibration">Accuracy Calibration</option>
              <option value="Short Circuit Test">Short Circuit Test</option>
            </select><br>
            <label>Criteria</label>
            <input type="text" name="criteria" required><br>

            <!-- <input type="text" name="tested_by" required><br> -->
            <input type="hidden" name="tested_by" value="<?php echo $_SESSION['name']; ?>">
            <button type="submit" name="add_test">Add Testing Details</button>
          </form>

          <!-- add test form end -->
        </section> <!-- tester-addtestSection end -->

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
              <p>Tester</p>
              <small class="text-muted"></small>
            </div>
            <!-- <div class="profile-photo">
              <img src="images/b8.jpg" alt="">
            </div> -->
          </div>
        </div> <!-- top end -->

        <!-- recent updates start -->
        <div class="recent_updates">
          <h2>Recent Updates</h2>
          <div class="updates">
            <div class="update">
              <div class="profile-photo">
                <img src="images/b9.jpg" alt="">
              </div>
              <div class="message">
                <p><b>Capacitor 220V</b>- Test Started (Engineer A)</p>
              </div>
            </div>
            <div class="update">
              <div class="profile-photo">
                <img src="images/b9.jpg" alt="">
              </div>
              <div class="message">
                <p><b> Mini Fuse 10A </b>- Test Passed (by Engineer B)</p>
              </div>
            </div>
            <div class="update">
              <div class="profile-photo">
                <img src="images/b9.jpg" alt="">
              </div>
              <div class="message">
                <p><b>Switchgear 5kV</b>- Test Failed (Reason: Overheating)</p>
              </div>
            </div>
          </div>

        </div> <!-- recent updates end -->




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
    <script src="tester-panel.js"></script>

  </body>

  </html>