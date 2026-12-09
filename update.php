<?php
session_start();

$servername = "localhost";
$serverid = "root";
$password = "";
$databasename = "drivedb";

$conn = mysqli_connect($servername, $serverid, $password, $databasename);
if(mysqli_connect_errno()) {
    echo "Database Connection Error: " . mysqli_connect_error();
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $studid = $_POST['studid'];
    $studfname = $_POST['studfname'];
    $studlname = $_POST['studlname'];
    $studemail = $_POST['studemail'];
    $studpassword = $_POST['studpassword'];
    $studkad = $_POST['studkad'];
    $studadd = $_POST['studadd'];
    $studpscode = $_POST['studpscode'];
    $studstate = $_POST['studstate'];
    $studsex = $_POST['studsex'];
    $studpnum = $_POST['studpnum'];

    $studphoto = $_FILES['studphoto']['name'];
    if($studphoto) {
        $target_dir = "images/";
        $target_file = $target_dir . basename($studphoto);
        move_uploaded_file($_FILES["studphoto"]["tmp_name"], $target_file);
    } else {
        $sql = "SELECT stud_photo FROM student WHERE stud_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $studid);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $studphoto = $row['stud_photo'];
        $stmt->close();
    }

    $sql = "UPDATE student SET stud_fname = ?, stud_lname = ?, stud_email = ?, stud_password = ?, stud_mykad = ?, stud_address = ?, stud_passcode = ?, stud_state = ?, stud_sex = ?, stud_pnumber = ?, stud_photo = ? WHERE stud_id = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        echo "Error preparing statement: " . $conn->error;
        exit();
    }
    $stmt->bind_param("ssssssssssss", $studfname, $studlname, $studemail, $studpassword, $studkad, $studadd, $studpscode, $studstate, $studsex, $studpnum, $studphoto, $studid);

    if ($stmt->execute()) {
        echo "<script>alert('Your personal information has been updated successfully.'); window.location.href = 'prsnlinfo.php';</script>";
    } else {
        echo "Error updating record: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
