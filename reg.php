<?php

session_start();

$servername = "localhost";
$serverid = "root";
$password = "";
$databasename = "drivedb";

$conn = mysqli_connect($servername, $serverid, $password, $databasename);
if(mysqli_connect_errno()) {
    echo "Database Connection Error" . mysqli_connect_error();
    exit();
}

// Check if form data is submitted
if (isset($_POST['studid'], $_POST['schid'], $_POST['classid'], $_POST['docphoto'], $_POST['registerstatus'])) {
    // Retrieve and sanitize POST data
    $studid = mysqli_real_escape_string($conn, $_POST['studid']);
    $schid = mysqli_real_escape_string($conn, $_POST['schid']);
    $classid = mysqli_real_escape_string($conn, $_POST['classid']);
    $docphoto = mysqli_real_escape_string($conn, $_POST['docphoto']);
    $registerstatus = mysqli_real_escape_string($conn, $_POST['registerstatus']);

    // Insert into `request` table
    $sql = "INSERT INTO `request` (`stud_id`, `sch_id`, `class_id`, `doc_photo`, `register_status`) 
            VALUES ('$studid', '$schid', '$classid', '$docphoto', '$registerstatus')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Registration successful');</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
    }
} else {
    echo "<script>alert('All fields are required');</script>";
}

mysqli_close($conn);




/*session_start();

$servername = "localhost";
$serverid = "root";
$password = "";
$databasename = "drivedb";

$conn = mysqli_connect($servername, $serverid, $password, $databasename);
if(mysqli_connect_errno()) {
    echo "Database Connection Error" . mysqli_connect_error();
    exit();
}

if (isset($_POST['studid']) && isset($_POST['schid'])
    && isset($_POST['classid']) && isset($_POST['docphoto']) && isset($_POST['registerstatus'])) {

    // Retrieve and sanitize POST data
    $studid = isset($_POST['studid']) ? mysqli_real_escape_string($conn, $_POST['studid']) : '';
    $schid = isset($_POST['schid']) ? mysqli_real_escape_string($conn, $_POST['schid']) : '';
    $classid = isset($_POST['classid']) ? mysqli_real_escape_string($conn, $_POST['classid']) : '';
    $docphoto = isset($_POST['docphoto']) ? mysqli_real_escape_string($conn, $_POST['docphoto']) : '';
    $registerstatus = isset($_POST['registerstatus']) ? mysqli_real_escape_string($conn, $_POST['registerstatus']) : '';

    // Perform validation checks
    if (empty($studid)) {
        echo "<script>alert('Student Id is required.');</script>";
        exit();
    }

    if (empty($schid)) {
        echo "<script>alert('School Id is required.');</script>";
        exit();
    }

    if (empty($classid)) {
        echo "<script>alert('Class Id is required.');</script>";
        exit();
    }

    // Validate existence of student, school, and class IDs
    $chkstud = "SELECT * FROM `student` WHERE `stud_id`='$studid';";
    $chksql = mysqli_query($conn, $chkstud);
    $chkrec = mysqli_num_rows($chksql);

    if ($chkrec == 0) {
        echo "<script>alert('Student Id Does Not Exist');</script>";
        exit();
    }

    $chksch = "SELECT * FROM `school` WHERE `sch_id`='$schid';";
    $chksql1 = mysqli_query($conn, $chksch);
    $chkrec1 = mysqli_num_rows($chksql1);

    if ($chkrec1 == 0) {
        echo "<script>alert('School Id Does Not Exist');</script>";
        exit();
    }

    $chkclass = "SELECT * FROM `class` WHERE `class_id`='$classid';";
    $chksql2 = mysqli_query($conn, $chkclass);
    $chkrec2 = mysqli_num_rows($chksql2);

    if ($chkrec2 == 0) {
        echo "<script>alert('Class Id Does Not Exist');</script>";
        exit();
    }

    // Fetch data from school and class tables
    $getdata1 = mysqli_fetch_assoc($chksql1);
    $getdata2 = mysqli_fetch_assoc($chksql2);

    // Insert into `request` table if all checks pass
    $sql = "INSERT INTO `request` (`stud_id`, `sch_id`, `class_id`, `doc_photo`, `register_status`) 
            VALUES ('$studid', '$schid', '$classid', '$docphoto', '$registerstatus');";

    $chksql3 = mysqli_query($conn, $sql);

    if ($chksql3) {
        echo "<script>alert('Successfully');</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
    }
}

// Close connection
mysqli_close($conn);*/


?>
