<?php
// login form
session_start(); 

// Database Connection
include "connection.php";

//Check Connection
if($conn->connect_error){
    die("Connection failed" . $conn->connect_error);
}
 
// Get Form Data 
if (isset($_POST['login'])) {
// $name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];

// Fetch users from DB
$query = "SELECT * FROM `login_register` Where email='$email' AND password='$password'";
$result = mysqli_query($conn,$query);
// $conn is your connection link to the database.
// $query is the SQL statement you want to run.
// PHP needs to know which database connection to use to run your query, especially if you have multiple connections open.


if ($result->num_rows > 0) {
    $row = mysqli_fetch_assoc($result);
    $role = $row['role'];
    $name = $row['name']; // name fetched from DB
    $tester_id = $row['tester_id'];


    $_SESSION['email'] = $row['email']; // save email in session
    $_SESSION['name'] = $name; // save name in session
    $_SESSION['role'] = $role; // save role in session
    $_SESSION['tester_id'] = $tester_id; // Needed for testers to see their products    




if ($role == 'admin') {
    header("Location: admin-panel.php");
    exit();
    
    // Sends the user to another page (redirects).
    // exit() ensures nothing else in the script runs after the redirection.

} elseif ($role == 'tester') {
    header("Location: tester-panel.php");
    exit();
} elseif ($role == 'cpri') {
    header("Location: cpri.php");
    exit();
}else{
    echo "<script>alert('Unknown Role!')</script>";
}
}
else {
    echo "<h1 style='color:red;'>Invalid Credentials</h1>";
}
}


// register form
// database connected above

if(isset($_POST['register'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];


$query = "INSERT INTO `login_register` (`name`,`email`,`password`,`role`)
VALUES('$name', '$email', '$password', '$role') ";

$data = mysqli_query($conn,$query);



if($data){

    if($role == "tester"){
    $id = $conn->insert_id;
    $tester_id = "TST" . str_pad($id , 3 , "0", STR_PAD_LEFT);

    $updateQuery= "UPDATE login_register SET tester_id = '$tester_id' WHERE id = $id";
    mysqli_query($conn ,$updateQuery);
    }

    echo '<script>alert("Registered Successfully")</script>';
    echo "<h1 style='color:#10B981;'>Registered Successfully</h1>";    
}else{
    echo mysqli_error($conn);
    echo '<script>alert("Registration Failed")</script>';
}
}


// connection close
$conn->close();
?>