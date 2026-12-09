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

// Check if user is logged in
if (!isset($_SESSION['admin_email'])) {
    header("Location: indexnew.php");
    exit();
}

// Get the email from session
$email = $_SESSION['admin_email'];

// Fetch the user's data from the database
$sql = "SELECT * FROM admin WHERE admin_email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $row = $result->fetch_assoc();
    $admin_id = $row['admin_id'];
    $admin_fname = $row['admin_fname'];
    $admin_lname = $row['admin_lname'];
    $admin_email = $row['admin_email'];
    $admin_password = $row['admin_password'];
    $admin_mykad = $row['admin_mykad'];
    $admin_pnumber = $row['admin_pnumber'];
    $admin_photo = $row['admin_photo'];
} else {
    echo "User not found.";
    exit();
}

$image = 'images/' . htmlspecialchars($admin_photo);
if (!file_exists($image)) {
    $image = 'images/default.jpg';
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Driving License Registration System</title>
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet"> <!-- url for icon -->
    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,600,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"> 
    <link rel="stylesheet" href="adminstyle.css"/> <!-- link dengan css file -->
</head>
<body>
   <div class="sidebar active">
    
    <div class="top">
        <div class="logo"> 
            <!--<i class="bx bx-car"></i> -->
            <span>IMKL SETAPAK</span>
        </div>
        <i class="bx bx-menu" id="btn"></i>
    </div>
    <div class="user">
        <img src="<?php echo $image; ?>" alt="me" class="img">
        
        <div>
            <p class="bold"><?php echo $admin_fname; ?></p>
            <p class="bold"><?php echo $admin_lname; ?></p>
            <p>Admin</p>
        </div>
    </div>
     <ul>
       <li>
        <li>
            <a href= "dashboard2.php" class="active">
                <i class="bx bxs-dashboard"></i>
                <span class="nav-item">Dashboard</span>
                </a>
        </li>
          <li>
            <a href= "adminpi.php" class="active">
                <i class="bx bx-body"></i>
                <span class="nav-item">Personal Info</span>
                </a>
        </li>
         <li>
            <a href= "indexsch.php" class="active">
                <i class="bx bxs-school"></i>
                <span class="nav-item">School Info</span>
                </a>
        </li>
        <li>
            <a href= "indexclass.php" class="active">
                <i class="bx bx-book"></i>
                <span class="nav-item">Class Info</span>
                </a>
        </li>
        <li>
            <a href="request.php">
                <i class="bx bx-alarm"></i>
                <span class="nav-item">Tasks</span>
            </a>
        </li>
        <li>
            <a href="indexnew.php">
                <i class="bx bxs-log-out"></i>
                <span class="nav-item">Log Out</span>
            </a>
            <span class="tooltip">Log Out</span>
        </li>

    </ul>
</div>
</div>

<div class="main-content">
    
    <div class="container">
        <h1>Driving License Registration System</h1>
    </div>
</div>

<script>
    let btn = document.querySelector('#btn')
    let sidebar = document.querySelector('.sidebar')

    btn.onclick = function () {
        sidebar.classList.toggle('active');
    };
</script>

</body>
</html>
