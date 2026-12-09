<?php
if (isset($_GET["class_id"])) {
    // Sanitize the input
    $class_id = $_GET["class_id"];

    $servername = "localhost";
    $serverid = "root";
    $password = "";
    $databasename = "drivedb";

    // Create connection
    $connection = mysqli_connect($servername, $serverid, $password, $databasename);

    // Check connection
    if (!$connection) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // Check if confirmation is received
    if (isset($_GET['confirm']) && $_GET['confirm'] === 'true') {
        // Prepare and execute the DELETE query using prepared statement
        $sql = "DELETE FROM class WHERE class_id=?";
        $stmt = $connection->prepare($sql);
        $stmt->bind_param("s", $class_id); // 's' for string

        if ($stmt->execute()) {
            // Record deleted successfully, redirect to index.php
            header("location: indexclass.php");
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
        echo "    window.location.href = 'deleteclass.php?class_id=" . htmlspecialchars($class_id) . "&confirm=true';";
        echo "} else {";
        echo "    window.location.href = 'indexclass.php';";
        echo "}";
        echo "</script>";
    }

    // Close connection
    mysqli_close($connection);
} else {
    // If class_id is not provided in the URL, redirect to index.php
    header("location: indexclass.php");
    exit;
}
?>
