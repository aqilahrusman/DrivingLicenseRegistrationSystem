<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "drivedb";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

function getClasses($conn) {
    $sql = "SELECT * FROM class";
    $result = $conn->query($sql);
    $classes = [];
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $classes[] = $row;
        }
    }
    return $classes;
}

function getSchools($conn) {
    $sql = "SELECT * FROM school";
    $result = $conn->query($sql);
    $schools = [];
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $schools[] = $row;
        }
    }
    return $schools;
}

$classes = getClasses($conn);
$schools = getSchools($conn);

$conn->close();
?>
