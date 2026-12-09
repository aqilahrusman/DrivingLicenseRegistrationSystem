<?php
session_start(); // Start session management

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "drivedb";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$response = array();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if student is logged in (you need to implement this part in your login process)
    if (!isset($_SESSION['stud_id'])) {
        $response['status'] = 'error';
        $response['message'] = 'Student not logged in';
        echo json_encode($response);
        exit; // Exit script if student is not logged in
    }
    
    // Retrieve data from POST request
    $stud_id = $_SESSION['stud_id'];
    $class_id = $_POST['class_id'];
    $school_id = $_POST['sch_id'];
    $total_payment = $_POST['total_payment']; // Retrieve total_payment from POST data
    $doc_photo = $_FILES['doc_photo']['name'];
    $status = "pending";  // or any other status you want to set
    $requestDate = date('Y-m-d H:i:s'); // Current date and time

    $target_dir = "uploads/";
    $target_file = $target_dir . basename($_FILES["doc_photo"]["name"]);

    // Move uploaded file to specified directory
    if (move_uploaded_file($_FILES["doc_photo"]["tmp_name"], $target_file)) {
        // Prepare SQL query to insert data into database
        $sql = "INSERT INTO request (stud_id, class_id, sch_id, total_payment, doc_photo, status, request_date) 
                VALUES ('$stud_id', '$class_id', '$school_id', '$total_payment','$doc_photo', '$status', '$requestDate')";

        // Execute SQL query
        if ($conn->query($sql) === TRUE) {
            // If query is successful, prepare success response
            $response['status'] = 'success';
            $response['message'] = 'Thank you for your submission! Waiting for approval (2-3 business days)';
        } else {
            // If query fails, prepare error response
            $response['status'] = 'error';
            $response['message'] = 'Error: ' . $sql . '<br>' . $conn->error;
        }
    } else {
        // If file upload fails, prepare error response
        $response['status'] = 'error';
        $response['message'] = 'Sorry, there was an error uploading your file.';
    }
} else {
    // Handle cases where request method is not POST (optional)
    $response['status'] = 'error';
    $response['message'] = 'Invalid request method';
}

// Close connection
$conn->close();

// Send JSON response back to client-side JavaScript (assuming this script is called via AJAX)
echo json_encode($response);
?>
