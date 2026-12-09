<?php 

$servername = "localhost";
$serverid = "root";
$password = "";
$databasename = "drivedb";

$conn = mysqli_connect($servername, $serverid, $password, $databasename);
    if(mysqli_connect_errno())
    {
        // to display error
        echo "Database Connection Error".mysql_error();
    }

?>