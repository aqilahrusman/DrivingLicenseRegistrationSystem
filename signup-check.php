<?php 
session_start(); 
$servername = "localhost";
$serverid = "root";
$password = "";
$databasename = "drivedb";

$conn = mysqli_connect($servername, $serverid, $password, $databasename);
if(mysqli_connect_error())
{
    // to display error
    echo "Database Connection Error".mysqli_error($conn);
}

if (isset($_POST['email']) && isset($_POST['password'])
    && isset($_POST['fname']) && isset($_POST['lname']) && isset($_POST['re_password'])) {

    function validate($data){
       $data = trim($data);
       $data = stripslashes($data);
       $data = htmlspecialchars($data);
       return $data;
    }

    $email = validate($_POST['email']);
    $pass = validate($_POST['password']);
    $re_pass = validate($_POST['re_password']);
    $ufname = validate($_POST['fname']);
    $ulname = validate($_POST['lname']);

    $user_data = '&email='. $email. '&fname='. $ufname. '&lname='. $ulname;

    if (empty($email)) {
        header("Location: signup.php?error=Email is required&$user_data");
        exit();
    } else if(empty($pass)){
        header("Location: signup.php?error=Password is required&$user_data");
        exit();
    } else if(empty($re_pass)){
        header("Location: signup.php?error=Re Password is required&$user_data");
        exit();
    } else if(empty($ufname)){
        header("Location: signup.php?error=First Name is required&$user_data");
        exit();
    } else if(empty($ulname)){
        header("Location: signup.php?error=Last Name is required&$user_data");
        exit();
    } else if($pass!== $re_pass){
        header("Location: signup.php?error=The confirmation password does not match&$user_data");
        exit();
    } else {
        $sql = "SELECT * FROM student WHERE stud_email ='$email' ";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
            header("Location: signup.php?error=The email is taken, try another&$user_data");
            exit();
        } else {
            $sql2 = "INSERT INTO student (stud_fname, stud_lname, stud_password, stud_email) VALUES('$ufname', '$ulname', '$pass', '$email')";
            $result2 = mysqli_query($conn, $sql2);
            if ($result2) {
                // Fetch the newly created user id
                $studId = mysqli_insert_id($conn);
                $_SESSION['stud_id'] = $studId;

                // Redirect to signup.php
                header("Location: signup.php");
                exit();
            } else {
                header("Location: signup.php?error=Unknown error occurred&$user_data");
                exit();
            }
        }
    }
} else {
    header("Location: signup.php");
    exit();
}
?>