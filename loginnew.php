<?php 
session_start();
include "driveconnect.php";

if (isset($_POST['email']) && isset($_POST['password'])) {

    function validate($data){
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }

    $email = validate($_POST['email']);
    $pass = validate($_POST['password']);

    if (empty($email)) {
        header("Location: indexnew.php?error=Email is required");
        exit();
    } else if (empty($pass)) {
        header("Location: indexnew.php?error=Password is required");
        exit();
    } else {
        $sql = "SELECT * FROM student WHERE stud_email='$email' AND stud_password='$pass'";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) === 1) {
            $row = mysqli_fetch_assoc($result);
            if ($row['stud_email'] === $email && $row['stud_password'] === $pass) {
                $_SESSION['stud_email'] = $row['stud_email'];
                $_SESSION['stud_fname'] = $row['stud_fname'];
                $_SESSION['stud_lname'] = $row['stud_lname'];
                $_SESSION['stud_id'] = $row['stud_id'];
                header("Location: pricing.php");
                exit();
            }
        } 
        
        $sqlad = "SELECT * FROM admin WHERE admin_email='$email' AND admin_password='$pass'";
        $result = mysqli_query($conn, $sqlad);

        if (mysqli_num_rows($result) === 1) {
            $row = mysqli_fetch_assoc($result);
            if ($row['admin_email'] === $email && $row['admin_password'] === $pass) {
                $_SESSION['admin_email'] = $row['admin_email'];
                $_SESSION['admin_fname'] = $row['admin_fname'];
                $_SESSION['admin_lname'] = $row['admin_lname'];
                $_SESSION['admin_id'] = $row['admin_id'];
                header("Location: dashboard2.php");
                exit();
            }
        }
        
        header("Location: indexnew.php?error=Incorrect Email or password");
        exit();
    }
} else {
    header("Location: indexnew.php");
    exit();
}
?>
