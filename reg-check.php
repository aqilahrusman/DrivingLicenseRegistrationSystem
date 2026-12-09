<?php
session_start(); // Ensure session is started
include "driveconnect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve data from form
    $classId = $_POST['chosen-class-id'];
    $schoolId = $_POST['chosen-school-id'];
    $status = 'Pending'; // Example initial status
    $requestDate = date('Y-m-d H:i:s'); // Current date and time

    if (isset($_SESSION['stud_id'])) {
    $studId = $_SESSION['stud_id'];
    // Debugging output
    echo "Debug: Retrieved stud_id from session: ". $studId;
} else {
    $studId = 0; // Set a default value or handle the error
    echo "Warning: Student ID not found in session. Using default value.";
}

    // Handle file upload
    if (isset($_FILES['document']) && $_FILES['document']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['document']['tmp_name'];
        $fileName = $_FILES['document']['name'];
        $fileSize = $_FILES['document']['size'];
        $fileType = $_FILES['document']['type'];

        // Example file upload directory
        $uploadDir = 'uploads/';

        // Ensure upload directory exists
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        // Generate unique file name to avoid collisions
        $uniqueFileName = time(). '_'. $fileName;
        $uploadFilePath = $uploadDir. $uniqueFileName;

                // Move uploaded file to destination
        if (move_uploaded_file($fileTmpPath, $uploadFilePath)) {
            // File upload successful, store file path in database
            $documentUpload = $uploadFilePath;
        } else {
            // File upload failed
            $documentUpload = ''; // Handle error or set default value
        }
    } else {
        // No file uploaded or error handling logic
        $documentUpload = ''; // Handle error or set default value
    }

    // Prepare and execute SQL insert statement
    $sql = "INSERT INTO request (stud_id, class_id, sch_id, doc_photo, status, request_date) VALUES (?,?,?,?,?,?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssss", $studId, $classId, $schoolId, $documentUpload, $status, $requestDate); // Adding stud_id to the binding parameters

    if ($stmt->execute()) {
        // Success
       ?>
        <script>
            // Redirect to index.php#step-5 using JavaScript after form submission
            window.location.href = 'regindex.php#step-5';
        </script>
        <?php
        exit();
    } else {
        // Error handling
        echo json_encode(array('message' => 'Error: '. $stmt->error));
    }
    
} else {
    // Handle invalid request
    echo json_encode(array('message' => 'Invalid request'));
}

$conn->close();
?>