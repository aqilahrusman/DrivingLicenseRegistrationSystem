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
if (!isset($_SESSION['stud_email'])) {
    header("Location: indexnew.php");
    exit();
}

// Get the email from session
$email = $_SESSION['stud_email'];

// Fetch the user's data from the database
$sql = "SELECT * FROM student WHERE stud_email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $row = $result->fetch_assoc();
    $stud_id = $row['stud_id'];
    $stud_fname = $row['stud_fname'];
    $stud_lname = $row['stud_lname'];
    $stud_email = $row['stud_email'];
    $stud_password = $row['stud_password'];
    $stud_mykad = $row['stud_mykad'];
    $stud_address = $row['stud_address'];
    $stud_passcode = $row['stud_passcode'];
    $stud_state = $row['stud_state'];
    $stud_sex = $row['stud_sex'];
    $stud_pnumber = $row['stud_pnumber'];
    $stud_photo = $row['stud_photo'];
} else {
    echo "User not found.";
    exit();
}

$image = 'images/' . htmlspecialchars($stud_photo);
if (!file_exists($image)) {
    $image = 'images/default.jpg';
}

$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,600,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="pslstyle.css">
    <link href ="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="styletry.css">
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    
    <title>Personal Information</title>
</head>
<body>
    <div class="sidebar active">
        <div class="top">
            <div class="logo">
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
        <h4 align="center"><b>PERSONAL INFORMATION</b></h4>
        <form name="pslinfo" class="shadow w-450 p-3" method="post" enctype="multipart/form-data" action="update.php">
            <div class="formbold-input-flex">
                <div>
                    <label for="studid" class="formbold-form-label">Student ID</label>
                    <input
                        type="text"
                        name="studid"
                        id="studid"
                        class="formbold-form-input"
                        value="<?php echo $stud_id; ?>"
                        readonly>
                </div>
            </div>
            <div class="formbold-input-flex">
                <div>
                    <label for="studfname" class="formbold-form-label">First Name</label>
                    <input
                        type="text"
                        name="studfname"
                        id="studfname"
                        placeholder="First Name"
                        class="formbold-form-input"
                        value="<?php echo $stud_fname; ?>">
                </div>
                <div>
                    <label for="studlname" class="formbold-form-label">Last Name</label>
                    <input
                        type="text"
                        name="studlname"
                        id="studlname"
                        placeholder="Last Name"
                        class="formbold-form-input"
                        value="<?php echo $stud_lname; ?>">
                </div>
            </div>
            <div class="formbold-input-flex">
                <div>
                    <label for="studphoto" class="formbold-form-label">Profile Picture</label>
                    <input
                        type="file"
                        name="studphoto"
                        id="studphoto"
                        class="formbold-form-input">
                </div>
                <div>
                    <label for="studkad" class="formbold-form-label">ID Card</label>
                    <input
                        type="number"
                        name="studkad"
                        id="studkad"
                        placeholder="e.g. XXXXXX-XX-XXXX"
                        class="formbold-form-input"
                        value="<?php echo $stud_mykad; ?>">
                </div>
            </div>
            <div class="formbold-input-flex">
                <div>
                    <label for="studemail" class="formbold-form-label">Email</label>
                    <input
                        type="email"
                        name="studemail"
                        id="studemail"
                        placeholder="e.g. example@gmail.com"
                        class="formbold-form-input"
                        value="<?php echo $stud_email; ?>">
                </div>
                <div>
                    <label for="studpassword" class="formbold-form-label">Password</label>
                    <input
                        type="password"
                        name="studpassword"
                        id="studpassword"
                        placeholder="Password"
                        class="formbold-form-input"
                        value="<?php echo $stud_password; ?>">
                </div>
            </div>
            <div class="formbold-mb-3">
                <label for="studadd" class="formbold-form-label">Address</label>
                <input
                    type="text"
                    name="studadd"
                    id="studadd"
                    placeholder="Address"
                    class="formbold-form-input formbold-mb-3"
                    value="<?php echo $stud_address; ?>">
            </div>
            <div class="formbold-input-flex">
                <div>
                    <label for="studstate" class="formbold-form-label">State</label>
                    <input
                        type="text"
                        name="studstate"
                        id="studstate"
                        placeholder="e.g. Melaka"
                        class="formbold-form-input"
                        value="<?php echo $stud_state; ?>">
                </div>
                <div>
                    <label for="studpscode" class="formbold-form-label">Postcode</label>
                    <input
                        type="number"
                        name="studpscode"
                        id="studpscode"
                        placeholder="e.g. 98200"
                        class="formbold-form-input"
                        value="<?php echo $stud_passcode; ?>">
                </div>
            </div>
            <div class="formbold-input-flex">
            <div>
                    <label for="studpnum" class="formbold-form-label">Phone Number</label>
                    <input
                        type="text"
                        name="studpnum"
                        id="studpnum"
                        placeholder="e.g. XXX-XXXXXXXX"
                        class="formbold-form-input"
                        value="<?php echo $stud_pnumber; ?>">
                </div>
                <div>
                    <label for="studsex" class="formbold-form-label">Gender</label>
                    <select name="studsex" id="studsex" class="formbold-form-input">
                        <option value="Male" <?php if($stud_sex == 'Male') echo 'selected'; ?>>Male</option>
                        <option value="Female" <?php if($stud_sex == 'Female') echo 'selected'; ?>>Female</option>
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

    /*let btn = document.querySelector('#btn')
    let sidebar = document.querySelector('.sidebar')

    btn.onclick = function () {
        sidebar.classList.toggle('active'); 
    } */ 
</script>
</body>
</html>
