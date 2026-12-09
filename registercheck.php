<?php
session_start();

// Database connection parameters
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "drivedb";

// Establish database connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Database Connection Error: " . $conn->connect_error);
}

// Check if user is logged in
if (!isset($_SESSION['stud_email'])) {
    header("Location: indexnew.php");
    exit();
}

// Function to safely retrieve data from $_POST
function getData($key, $conn, $default = '') {
    return isset($_POST[$key]) ? $conn->real_escape_string($_POST[$key]) : $default;
}

// Function to safely retrieve uploaded file information
function getFileData($key) {
    if (isset($_FILES[$key]) && $_FILES[$key]['error'] === UPLOAD_ERR_OK) {
        return $_FILES[$key];
    }
    return null;
}

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Retrieve form data
    $class_id = getData('class_id', $conn);
    $sch_id = getData('sch_id', $conn);

    // Process file upload for document (IC)
    $uploaded_file = getFileData('document');
    $doc_photo = '';

    if ($uploaded_file) {
        // Define upload directory and move uploaded file
        $upload_dir = "images/";
        $doc_photo = $upload_dir . basename($uploaded_file['name']);

        if (!move_uploaded_file($uploaded_file['tmp_name'], $doc_photo)) {
            echo '<script>alert("Failed to upload document.");</script>';
            exit();
        }
    }

    // Get the stud_id of the logged-in user from session
    $stud_id = $_GET['stud_id'];

    // Prepare SQL statement for inserting data
    $sql = "INSERT INTO `request` (`stud_id`, `class_id`, `sch_id`, `doc_photo`, `register_status`)
            VALUES (?, ?, ?, ?, ?)";

    // Prepare and bind parameters
    $stmt = $conn->prepare($sql);
    $register_status = "Pending";    // Initial status for registration

    $stmt->bind_param("sssss", $stud_id, $class_id, $sch_id, $doc_photo, $register_status);

    // Execute SQL statement
    if ($stmt->execute()) {
        echo '<script>alert("Your registration request has been submitted successfully.");</script>';
    } else {
        echo '<script>alert("Error: ' . $stmt->error . '");</script>';
    }

    // Close statement and database connection
    $stmt->close();
}

// Close database connection
$conn->close();
?>
