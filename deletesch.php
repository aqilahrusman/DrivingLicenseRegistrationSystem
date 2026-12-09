<?php
// Check if sch_id is provided in the URL
if(isset($_GET["sch_id"])){
    // Validate and sanitize the input
    $sch_id = $_GET["sch_id"]; // Since it's a string, we do not need intval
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
        // Prepare and execute the DELETE query
        $stmt = $connection->prepare("DELETE FROM school WHERE sch_id = ?");
        $stmt->bind_param("s", $sch_id); // "s" denotes the type string

        if ($stmt->execute() === TRUE) {
            // Record deleted successfully, redirect to index.php
            header("location: indexsch.php");
            exit;
        } else {
            // Error occurred during deletion, display error message
            echo "Error deleting record: " . $connection->error;
        }
        $stmt->close();
    } else {
        // JavaScript confirmation prompt
        echo "<script>";
        echo "if(confirm('Are you sure you want to delete this record?')) {";
        echo "    window.location.href = 'deletesch.php?sch_id=" . urlencode($sch_id) . "&confirm=true';";
        echo "} else {";
        echo "    window.location.href = 'indexsch.php';";
        echo "}";
        echo "</script>";
    }

    // Close connection
    mysqli_close($connection);
} else {
    // If sch_id is not provided in the URL, redirect to index.php
    header("location:indexsch.php");
    exit;
}
?>
