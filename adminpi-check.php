<?php
session_start();

$servername = "localhost";
$serverid = "root";
$password = "";
$databasename = "drivedb";

$conn = mysqli_connect($servername, $serverid, $password, $databasename);
if (mysqli_connect_errno()) {
    echo "Database Connection Error: " . mysqli_connect_error();
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $admin_id = $_POST['admin_id'];
    $admin_fname = $_POST['admin_fname'];
    $admin_lname = $_POST['admin_lname'];
    $admin_email = $_POST['admin_email'];
    $admin_password = $_POST['admin_password'];
    $admin_pnumber = $_POST['admin_pnumber'];
    $admin_mykad = $_POST['admin_mykad'];
    $admin_sex = isset($_POST['admin_sex']) ? $_POST['admin_sex'] : '';  // Ensure 'admin_sex' is set

    $admin_photo = $_FILES['admin_photo']['name'];
    if ($admin_photo) {
        $target_dir = "images/";
        $target_file = $target_dir . basename($admin_photo);
        move_uploaded_file($_FILES["admin_photo"]["tmp_name"], $target_file);
    } else {
        $sql = "SELECT admin_photo FROM admin WHERE admin_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $admin_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $admin_photo = $row['admin_photo'];
        $stmt->close();
    }

    $sql = "UPDATE admin SET admin_fname = ?, admin_lname = ?, admin_email = ?, admin_password = ?, admin_mykad = ?, admin_pnumber = ?, admin_photo = ?, admin_sex = ? WHERE admin_id = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        echo "Error preparing statement: " . $conn->error;
        exit();
    }
    $stmt->bind_param("sssssssss", $admin_fname, $admin_lname, $admin_email, $admin_password, $admin_mykad, $admin_pnumber, $admin_photo, $admin_sex, $admin_id);

    if ($stmt->execute()) {
        echo "<script>alert('Your information has been updated successfully.'); window.location.href = 'adminpi.php';</script>";
    } else {
        echo "Error updating record: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
