<?php
include "driveconnect.php";
session_start();
include "driveconnect.php";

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
$stud_fname = "";
$stud_lname = "";
$stud_email = "";
$stud_mykad = "";
$stud_address = "";
$stud_passcode = "";
$stud_state = "";
$stud_sex = "";
$stud_pnumber = "";
$stud_password = "";
$stud_photo = "";
$errorMessage = "";
$successMessage = "";

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    // GET: show data to client
    if (!isset($_GET["stud_id"])) {
        header("location: indexstudent.php");
        exit;
    }

    $stud_id = $_GET["stud_id"];

    $sql = "SELECT * FROM student WHERE stud_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $stud_id); // 's' for string

    $stmt->execute();
    $result = $stmt->get_result();

    if (!$result) {
        // Query execution failed, handle the error
        die('Error: ' . $stmt->error);
    }

    $row = $result->fetch_assoc();
    if (!$row) {
        header("location: indexstudent.php");
        exit;
    }

    // Fetch data from database
    $stud_fname = $row["stud_fname"];
    $stud_lname = $row["stud_lname"];
    $stud_email = $row["stud_email"];
    $stud_mykad = $row["stud_mykad"];
    $stud_address = $row["stud_address"];
    $stud_passcode = $row["stud_passcode"];
    $stud_state = $row["stud_state"];
    $stud_sex = $row["stud_sex"];
    $stud_pnumber = $row["stud_pnumber"];
    $stud_password = $row["stud_password"];
    $stud_photo = $row["stud_photo"];
    $stmt->close();
} else {
    // POST: update data to client
    $stud_id = $_POST["stud_id"];
    $stud_fname = $_POST["stud_fname"];
    $stud_lname = $_POST["stud_lname"];
    $stud_email = $_POST["stud_email"];
    $stud_mykad = $_POST["stud_mykad"];
    $stud_address = $_POST["stud_address"];
    $stud_passcode = $_POST["stud_passcode"];
    $stud_state = $_POST["stud_state"];
    $stud_sex = $_POST["stud_sex"];
    $stud_pnumber = $_POST["stud_pnumber"];
    $stud_password = $_POST["stud_password"];

    do {
        if (empty($stud_id) || empty($stud_fname) || empty($stud_lname) || empty($stud_email) || empty($stud_password) || empty($stud_mykad) || empty($stud_address) || empty($stud_passcode) || empty($stud_state) || empty($stud_sex) || empty($stud_pnumber)) {
            $errorMessage = "All fields are required";
            break;
        }

        $sql = "UPDATE student SET stud_fname=?, stud_lname=?, stud_email=?, stud_password=?, stud_mykad=?, stud_address=?, stud_passcode=?, stud_state=?, stud_sex=?, stud_pnumber=? WHERE stud_id=?";
        $stmt = $conn->prepare($sql);

        $stmt->bind_param("sssssssssss", $stud_fname, $stud_lname, $stud_email, $stud_password, $stud_mykad, $stud_address, $stud_passcode, $stud_state, $stud_sex, $stud_pnumber, $stud_id);

        if (!$stmt->execute()) {
            $errorMessage = "Query Error: " . $stmt->error;
            break;
        }

        $stmt->close();
        $conn->close();
        

        // Redirect to the index page after success
        header("location: indexstudent.php");
        exit;
    } while (false);

    // Close the database connection
    if ($conn) {
        mysqli_close($conn);
    }
}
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
    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Poppins', sans-serif;
    }
    .img { /* for image profile */
        width: 50px;
        border-radius: 100%;
        border: 1px solid #eee;
    }
    .sidebar { /*sidebar punya kotak */
        position: fixed;
        top: 0;
        left: 0;
        height: 180vh;
        width: 90px;
        background-color: #12171e;
        padding: 0.4rem 0.8rem;
    }
    .sidebar.active ~ .main-content { /* menu driving license reg punya main page */
        left: 250px;
        width: calc(100% - 250px);
    }
    .sidebar.active {
        width: 250px;
    }
    .sidebar #btn { /* button menu punya size */
        position: absolute;
        color: #fff;
        top: .4rem;
        left: 50%;
        font-size: 1.2rem;
        line-height: 50px;
        transform: translateX(-50%);
        cursor: pointer;
        transition: all 0.5s ease;
    }
    .sidebar.active #btn {
        left: 90%;
    }
    .sidebar .top .logo { 
        color: #fff;
        display: flex;
        height: 50px;
        width: 100%;
        align-items: center;
        pointer-events: none;
        opacity: 0;
    }
    .sidebar .top .logo span { /* text "DRIVING LICENSE REGISTRATION" dalam sidebar */
        font-size: 18px; /* Adjust this value to change the font size */
    }
    .sidebar.active .top .logo {
        opacity: 1;
    }
    .user {
        display: flex;
        align-items: center;
        margin: 1rem 0;
    }
    .user p {
        color: #fff;
        opacity: 1;
        margin-left: 1rem;
    }
    .bold { /* nama punya font*/
        font-weight: 800;
        margin: auto;
    }
    .sidebar p {
        opacity: 0;
    }
    .sidebar.active p {
        opacity: 1;
    }
    .sidebar ul.nav li {
        position: relative;
        list-style-type: none;
        height: 35px;
        width: 100%;
        margin: 0.8rem auto;
        line-height: 35px;
    }
    .sidebar ul.nav li a { /*icon punya position dlm sidebar */
        color: #fff;
        display: flex; 
        align-items: center;
        text-decoration: none; 
        border-radius: 1rem;
    }
    .sidebar ul.nav li a:hover { /* kalau cursor pergi kt sidebar nanti ada background */
        background-color: #fff;
        color: #12171e;
    }
    .sidebar ul.nav li a i {
        min-width: 50px; /* Set a fixed width for the icons */
        text-align: center;
        height: 50px;
        border-radius: 12px;
        line-height: 50px;
    }
    .sidebar .nav-item {
        opacity: 0;
    }
    .sidebar.active .nav-item {
        opacity: 1;
    }
    .sidebar ul.nav li .nav-item {
        font-size: 14px;
    }
    .sidebar ul.nav li .tooltip {
        position: absolute;
        left: 125px;
        top: 50%;
        transform: translate(-50%, -50%);
        box-shadow: 0 0.5rem 0.8rem rgba(0, 0, 0, 0.2);
        border-radius: .6rem;
        padding: .4rem 1.2rem;
        line-height: 1.8rem;
        z-index: 20;
        opacity: 0; 
    }
    .sidebar ul.nav li:hover .tooltip {
        opacity: 1;
    }
    .sidebar.active ul.nav li .tooltip {
        display: none;
    }
    .main-content {
        position: relative; 
        background-color: #eee; 
        min-height: 100vh;
        top: 0;
        left: 80px;
        transition: left 0.5s ease;
        width: calc(100% - 90px);
        padding: 1rem;
        transition: margin-left 0.5s ease;
    }
    .container {
        display: flex;
        justify-content: space-between;
    }
    body {
        background-color: #eeeefc;
        font-family: 'Poppins', sans-serif;
        margin: 0;
        padding: 0;
    }
    .container {
        background-color: white;
        padding: 20px;
        border-radius: 15px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
    .address-column {
        width: 300px;
        word-break: break-word;
    }
    th, td {
        border: 1px solid #dee2e6;
    }
    .edit-btn {
        background-color: #007bff;
        color: #fff;
        border: none;
    }
    .edit-btn:hover {
        background-color: #0056b3;
        color: #fff;
    }
    .delete-btn {
        background-color: #dc3545;
        color: #fff;
        border: none;
    }
    .delete-btn:hover {
        background-color: #c82333;
        color: #fff;
    }
    th, td {
        text-align: center;
    }
    .box {
        background-color: white;
        padding: 20px;
        border-radius: 15px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        margin-top: 20px;
    }
    table {
        margin: 0;
        padding: 0;
        width: 100%;
        border-collapse: collapse;
    }
    th, td {
        padding: 10px;
    }
    th {
        background-color: #f1f1f1;
    }
    .search-bar {
        margin-bottom: 20px;
        display: flex;
        justify-content: flex-end;
        padding-right: 15px;
        position: relative;
        max-width: 100%;
    }
    .search-bar input {
        width: 100%;
        max-width: 300px;
        padding-right: 30px;
    }
    .search-bar .fa-search {
        position: absolute;
        right: 20px;
        top: 50%;
        transform: translateY(-50%);
        color: #aaa;
    }
    @media (max-width: 768px) {
        .search-bar input {
            max-width: 70%;
        }
    }
    @media (max-width: 480px) {
        .search-bar input {
            max-width: 90%;
        }
    }
</style>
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
            <p class="bold"><?php echo $admin_fname; ?></p>
            <p class="bold"><?php echo $admin_lname; ?></p>
            <p>Admin</p>
        </div>
    </div>
    <ul class="nav">
        <li>
            <a href="dashboard2.php" class="active">
                <i class="bx bxs-dashboard"></i>
                <span class="nav-item">Dashboard</span>
            </a>
        </li>
        <li>
            <a href="adminpi.php" class="active">
                <i class="bx bx-body"></i>
                <span class="nav-item">Personal Info</span>
            </a>
        </li>
        <li>
            <a href="indexsch.php" class="active">
                <i class="bx bxs-school"></i>
                <span class="nav-item">School Info</span>
            </a>
        </li>
        <li>
            <a href="indexclass.php" class="active">
                <i class="bx bx-book"></i>
                <span class="nav-item">Class Info</span>
            </a>
        </li>
        <li>
            <a href="indexstudent.php" class="active">
                <i class="bx bx-book"></i>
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
    <form name="pslinfo" class="shadow w-450 p-3" method="post" enctype="multipart/form-data">
        <?php if (!empty($errorMessage)) : ?>
            <div class="alert alert-danger"><?php echo $errorMessage; ?></div>
        <?php endif; ?>

        <input type="hidden" name="stud_id" value="<?php echo $stud_id; ?>">

        <div class="formbold-input-flex">
            <div>
                <label for="stud_fname" class="formbold-form-label">First Name</label>
                <input
                    type="text"
                    name="stud_fname"
                    id="stud_fname"
                    placeholder="First Name"
                    class="formbold-form-input"
                    value="<?php echo $stud_fname; ?>">
            </div>
            <div>
                <label for="stud_lname" class="formbold-form-label">Last Name</label>
                <input
                    type="text"
                    name="stud_lname"
                    id="stud_lname"
                    placeholder="Last Name"
                    class="formbold-form-input"
                    value="<?php echo $stud_lname; ?>">
            </div>
        </div>
        <div class="formbold-input-flex">
            <div>
                <label for="stud_photo" class="formbold-form-label">Profile Picture</label><br>
                <?php if (!empty($stud_photo)): ?>
                    <img src="images/<?php echo $stud_photo; ?>" alt="Student Photo" style="width:100px; height:auto;">
                <?php else: ?>
                    <p>No photo uploaded</p>
                <?php endif; ?>
            </div>
            <div>
                <label for="stud_mykad" class="formbold-form-label">ID Card</label>
                <input
                    type="text"
                    name="stud_mykad"
                    id="stud_mykad"
                    placeholder="e.g. XXXXXX-XX-XXXX"
                    class="formbold-form-input"
                    value="<?php echo $stud_mykad; ?>"readonly>
            </div>
        </div>
        <div class="formbold-input-flex">
            <div>
                <label for="stud_email" class="formbold-form-label">Email</label>
                <input
                    type="email"
                    name="stud_email"
                    id="stud_email"
                    placeholder="e.g. example@gmail.com"
                    class="formbold-form-input"
                    value="<?php echo $stud_email; ?>"readonly>
            </div>
            <div>
                <label for="stud_password" class="formbold-form-label">Password</label>
                <input
                    type="password"
                    name="stud_password"
                    id="stud_password"
                    placeholder="Password"
                    class="formbold-form-input"
                    value="<?php echo $stud_password; ?>"readonly>
            </div>
        </div>
        <div class="formbold-mb-3">
            <label for="stud_address" class="formbold-form-label">Address</label>
            <input
                type="text"
                name="stud_address"
                id="stud_address"
                placeholder="Address"
                class="formbold-form-input formbold-mb-3"
                value="<?php echo $stud_address; ?>"readonly>
        </div>
        <div class="formbold-input-flex">
            <div>
                <label for="stud_state" class="formbold-form-label">State</label>
                <input
                    type="text"
                    name="stud_state"
                    id="stud_state"
                    placeholder="e.g. Melaka"
                    class="formbold-form-input"
                    value="<?php echo $stud_state; ?>"readonly>
            </div>
            <div>
                <label for="stud_passcode" class="formbold-form-label">Postcode</label>
                <input
                    type="text"
                    name="stud_passcode"
                    id="stud_passcode"
                    placeholder="e.g. 98200"
                    class="formbold-form-input"
                    value="<?php echo $stud_passcode; ?>"readonly>
            </div>
        </div>
        <div class="formbold-input-flex">
            <div>
                <label for="stud_pnumber" class="formbold-form-label">Phone Number</label>
                <input
                    type="text"
                    name="stud_pnumber"
                    id="stud_pnumber"
                    placeholder="e.g. XXX-XXXXXXXX"
                    class="formbold-form-input"
                    value="<?php echo $stud_pnumber; ?>"readonly>
            </div>
            <div>
                <label for="stud_sex" class="formbold-form-label">Gender</label>
                <input
                    type="text"
                    name="stud_sex"
                    id="stud_sex"
                    class="formbold-form-input"
                    value="<?php echo $stud_sex; ?>"readonly>
            </div>
        </div>
        <div>
            <button type="submit" class="formbold-btn" onclick="showSuccessMessage()">Update</button>
            <button type="button" class="formbold-btn" onclick="cancelUpdate()">Cancel</button>
        </div>
    </form>
</div>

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
<script>
        function showSuccessMessage() {
        // Show the success message
        document.getElementById('successMessage').style.display = 'block';

        // Hide the message after 3 seconds (3000 milliseconds)
        setTimeout(function() {
            document.getElementById('successMessage').style.display = 'none';
        }, 3000);

        // Optionally, you can submit the form here if needed
        // document.getElementById('updateForm').submit();
    }
    function cancelUpdate() {
        // Redirect to your desired page
        window.location.href = "indexstudent.php"; // Replace with your desired URL
    }
</script>
</body>
</html>
