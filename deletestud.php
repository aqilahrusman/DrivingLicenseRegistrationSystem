<?php
include "driveconnect.php";
if (isset($_GET["stud_id"])) {
    // Sanitize the input
    $stud_id = $_GET["stud_id"];

    // Check if confirmation is received
    if (isset($_GET['confirm']) && $_GET['confirm'] === 'true') {
        // Prepare and execute the DELETE query using prepared statement
        $sql = "DELETE FROM student WHERE stud_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $stud_id); // 's' for string

        if ($stmt->execute()) {
            // Record deleted successfully, redirect to index.php
            header("location: indexstudent.php");
            exit;
        } else {
            // Error occurred during deletion, display error message
            echo "Error deleting record: " . $stmt->error;
        }

        $stmt->close();
    } else {
        // JavaScript confirmation prompt
        echo "<script>";
        echo "if(confirm('Are you sure you want to delete this record?')) {";
        echo "    window.location.href = 'deletestud.php?stud_id=" . htmlspecialchars($stud_id) . "&confirm=true';";
        echo "} else {";
        echo "    window.location.href = 'indexstudent.php';";
        echo "}";
        echo "</script>";
    }

    // Close connection
    mysqli_close($connection);
} else {
    // If stud_id is not provided in the URL, redirect to index.php
    header("location: indexstudent.php");
    exit;
}
?>
