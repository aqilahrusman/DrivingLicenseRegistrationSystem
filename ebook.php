<?php
session_start();
$servername = "localhost";
$serverid = "root";
$password = "";
$databasename = "drivedb";

$conn = mysqli_connect($servername, $serverid, $password, $databasename);
if(mysqli_connect_errno()) {
    // Display error
    echo "Database Connection Error" . mysqli_connect_error();
    exit();
}

// Check if user is logged in
if (!isset($_SESSION['stud_email'])) {
    header("Location: indexnew.php");
    exit();
}

// Get the email from session
$email = $_SESSION['stud_email'];


// Fetch the user's first name from the database
$sql = "SELECT stud_fname,stud_lname, stud_photo FROM student WHERE stud_email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

// Check if user exists in the database
if ($result->num_rows === 1) {
    $row = $result->fetch_assoc();
    $stud_fname = $row['stud_fname'];
    $stud_lname = $row['stud_lname'];
    $stud_photo = $row['stud_photo'];
} else {
    // Handle case where user is not found
    echo "User not found.";
    exit();
}

// Function to check for the existence of image files with various extensions
$image = 'images/' . htmlspecialchars($stud_photo);
if (!file_exists($image)) {
    $image = 'images/default.jpg'; // Fallback to a default image if the specified one doesn't exist
}



// Close the connection
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IMKL Registration</title>
    <!-- Box-icon -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,600,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="ebookstyle2.css">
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
            <p class="bold"><?php echo $stud_fname; ?></p>
            <p class="bold"><?php echo $stud_lname; ?></p>
            <p>Student</p>
        </div> 
    </div> 
    <ul>
        <li>
            <a href= "pricing.php" class="active">
                <i class="bx bx-home"></i>
                <span class="nav-item">Main Page</span>
                </a>
            <span class="tooltip">Main Page</span>
        </li>
        <li>
            <a href= "prsnlinfo.php">
                <i class="bx bx-body"></i>
                <span class="nav-item">Personal Info</span>
            </a>
            <span class="tooltip">Personal Info</span>
        </li>
        <li>
            <a href= "register_page.php"  >
                <i class="bx bxs-food-menu"></i>
                <span class="nav-item">Class Registration</span>
            </a>
            <span class="tooltip">Class Registration</span>
        </li>
        <li>
            <a href="ebook.php">
                <i class="bx bxs-food-menu"></i>
                <span class="nav-item">E-book</span>
            </a>
            <span class="tooltip">E-book</span>
        </li>
          <li>
            <a href="stud_request.php">
                <i class="bx bx-revision"></i>
                <span class="nav-item">Request Status</span>
            </a>
            <span class="tooltip">Request Status</span>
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

<div class="main-content">

     <div class="post container"> 
        <!-- Post 1 -->
        <div class="post-box news">
            <img src="images/automatic.jpg" alt="" class="post-img">
            <h2 class="category">Automatic Car</h2>
            <a href="https://eds.kpp4u.com/pdf/KPP_DA.pdf" class="post-title">Class DA Automatic</a>
            <!--<span class="post-date">JAN 02, 2024</span>-->
        </div>
       
        <div class="post-box news">
            <img src="images/manualcar.jpg" alt="" class="post-img">
            <h2 class="category">Manual Car</h2>
            <a href="https://eds.kpp4u.com/pdf/KPP_D.pdf" class="post-title">Class D Manual</a>
            
        </div>

        <div class="post-box news">
            <img src="images/motorcycle.jpg" alt="" class="post-img">
            <h2 class="category">B/B2</h2>
            <a href="https://eds.kpp4u.com/pdf/KPP_B.pdf" class="post-title">Motorcycle/Motorbike</a>
        </div>
        
        
    </div> 
</div>

   <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.1/jquery.min.js" integrity="sha512-aVKKRRi/Q/YV+4mjoKBsE4x3H+BkegoM/em46NNlCqNTmUYADjBbeNefNxYV7giUp0VxICtqdrbqU7iVaeZNXA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="mainnn.js"></script>

<script>
// nav background
let header = document.querySelector("header");

window.addEventListener("scroll", () => {
    header.classList.toggle("shadow", window.scrollY > 0)
})

//Filter
$(document).ready(function () {
    $(".filter-item").click(function () {
        const value = $(this).attr("data-filter");
        if (value == "all"){
            $(".post-box").show("1000")
        } else{
            $(".post-box")
                .not("." + value)
                .hide(1000);
            $(".post-box")
            .filter("." + value)
            .show("1000")
        }
    });
    $(".filter-item").click(function () {
        $(this).addClass("active-filter").siblings().removeClass("active-filter")
    });
</script>

<script>
    let btn = document.querySelector('#btn')
    let sidebar = document.querySelector('.sidebar')

    btn.onclick = function () {
        sidebar.classList.toggle('active');
    };
</script>

</body>
</html>