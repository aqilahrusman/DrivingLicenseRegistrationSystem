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
    header("Location: adminpi.php");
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
    $admin_sex = $row['admin_sex'];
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
<html>
<head>
    <link rel="stylesheet" href="pslstyle.css">
    <link rel="stylesheet" href="styletry.css">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,600,700&display=swap" rel="stylesheet">
    <link href ="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script> 
    
    
    <title>Personal Information</title>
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
            <a href="indexstudent.php" class="active">
                <i class="bx bx-user"></i>
                <span class="nav-item">Student Info</span>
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
        <h4 align="center"><b>PERSONAL INFORMATION</b></h4>
        <form name="pslinfo" class="shadow w-450 p-3" method="post" enctype="multipart/form-data" action="adminpi-check.php">
            <div class="formbold-input-flex">
                <div>
                    <label for="admin_id" class="formbold-form-label">Admin ID</label>
                    <input
                        type="text"
                        name="admin_id"
                        id="admin_id"
                        class="formbold-form-input"
                        value="<?php echo $admin_id; ?>"
                        readonly>
                </div>
            </div>
            <div class="formbold-input-flex">
                <div>
                    <label for="admin_fname" class="formbold-form-label">First Name</label>
                    <input
                        type="text"
                        name="admin_fname"
                        id="admin_fname"
                        placeholder="First Name"
                        class="formbold-form-input"
                        value="<?php echo $admin_fname; ?>">
                </div>
                <div>
                    <label for="admin_lname" class="formbold-form-label">Last Name</label>
                    <input
                        type="text"
                        name="admin_lname"
                        id="admin_lname"
                        placeholder="Last Name"
                        class="formbold-form-input"
                        value="<?php echo $admin_lname; ?>">
                </div>
            </div>
            <div class="formbold-input-flex">
                <div>
                    <label for="admin_photo" class="formbold-form-label">Profile Picture</label>
                    <input
                        type="file"
                        name="admin_photo"
                        id="admin_photo"
                        class="formbold-form-input">
                </div>
                <div>
                    <label for="admin_mykad" class="formbold-form-label">ID Card</label>
                    <input
                        type="number"
                        name="admin_mykad"
                        id="admin_mykad"
                        placeholder="e.g. XXXXXX-XX-XXXX"
                        class="formbold-form-input"
                        value="<?php echo $admin_mykad; ?>">
                </div>
            </div>
            <div class="formbold-input-flex">
                <div>
                    <label for="admin_email" class="formbold-form-label">Email</label>
                    <input
                        type="email"
                        name="admin_email"
                        id="admin_email"
                        placeholder="e.g. example@gmail.com"
                        class="formbold-form-input"
                        value="<?php echo $admin_email; ?>"readonly>
                </div>
                <div>
                    <label for="admin_password" class="formbold-form-label">Password</label>
                    <input
                        type="password"
                        name="admin_password"
                        id="admin_password"
                        placeholder="Password"
                        class="formbold-form-input"
                        value="<?php echo $admin_password; ?>"readonly>
                </div>
            </div>
        
            <div class="formbold-input-flex">
            <div>
                    <label for="admin_pnumber" class="formbold-form-label">Phone Number</label>
                    <input
                        type="text"
                        name="admin_pnumber"
                        id="admin_pnumber"
                        placeholder="e.g. XXX-XXXXXXXX"
                        class="formbold-form-input"
                        value="<?php echo $admin_pnumber; ?>">
                </div>

                <div>
                    <label for="admin_sex" class="formbold-form-label">Gender</label>
                    <select name="admin_sex" id="admin_sex" class="formbold-form-input">
                        <option value="Male" <?php if($admin_sex == 'Male') echo 'selected'; ?>>Male</option>
                        <option value="Female" <?php if($admin_sex == 'Female') echo 'selected'; ?>>Female</option>
                    </select>
                </div>


            </div>
            <div>
                <button type = "submit" id = "update" value = "Update" class=" formbold-btn">Update</button>
                <button type="reset" class=" formbold-btn">Cancel</button>
            </div>
        </form>
    </div>
    <script src="script.js"></script>

     <script>
        let btn = document.querySelector('#btn');
let sidebar = document.querySelector('.sidebar');
let sidebarItems = document.querySelectorAll('.sidebar ul li');

btn.onclick = function () {
    sidebar.classList.toggle('active');
    sidebarItems.forEach(item => {
        item.classList.toggle('hide');
    });
};

</script>
</body>
</html>
<?php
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
    header("Location: adminpi.php");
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
    $admin_sex = $row['admin_sex'];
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