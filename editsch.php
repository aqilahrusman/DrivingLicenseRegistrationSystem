<?php
$servername = "localhost";
$serverid = "root";
$password = "";
$databasename = "drivedb";

$connection = mysqli_connect($servername, $serverid, $password, $databasename);

$sch_id = "";
$sch_name = "";
$sch_email = "";
$sch_pnumber = "";
$sch_address = "";
$errorMessage = "";
$successMessage = "";

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    // GET: show data client
    if (!isset($_GET["sch_id"])) {
        header("location: indexsch.php");
        exit;
    }

    $id = mysqli_real_escape_string($connection, $_GET["sch_id"]);

    $sql = "SELECT * FROM school WHERE sch_id='$id'";

    $result = mysqli_query($connection, $sql);

    if (!$result) {
        // Query execution failed, handle the error
        die('Error: ' . mysqli_error($connection));
    }

    $row = $result->fetch_assoc();
    if (!$row) {
        header("location: indexsch.php");
        exit;
    }

    $sch_id = $row["sch_id"];
    $sch_name = $row["sch_name"];
    $sch_email = $row["sch_email"];
    $sch_pnumber = $row["sch_pnumber"];
    $sch_address = $row["sch_address"];
} else {
    // POST: update data client

    $sch_id = $_POST["sch_id"];
    $sch_name = $_POST["sch_name"];
    $sch_email = $_POST["sch_email"];
    $sch_pnumber = $_POST["sch_pnumber"];
    $sch_address = $_POST["sch_address"];

    do {
        if (empty($sch_id) || empty($sch_name) || empty($sch_email) || empty($sch_pnumber) || empty($sch_address)) {
            $errorMessage = "All fields are required";
            break;
        }

        $sch_id = mysqli_real_escape_string($connection, $sch_id);
        $sch_name = mysqli_real_escape_string($connection, $sch_name);
        $sch_email = mysqli_real_escape_string($connection, $sch_email);
        $sch_pnumber = mysqli_real_escape_string($connection, $sch_pnumber);
        $sch_address = mysqli_real_escape_string($connection, $sch_address);

        $sql = "UPDATE school SET sch_name='$sch_name', sch_email='$sch_email', sch_pnumber='$sch_pnumber', sch_address='$sch_address' WHERE sch_id='$sch_id'";

        $result = mysqli_query($connection, $sql);

        if (!$result) {
            $errorMessage = "Query Error: " . mysqli_error($connection);
            break;
        } 

        // Redirect to the index page after success
        header("location: indexsch.php");
        exit;

    } while (false);
    // Close the database connection
    mysqli_close($connection);
}
?>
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School</title>
    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,600,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet"> 
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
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


.main-container {
    display: flex;
    justify-content: space-between;
}
/* Global Styles */
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    font-family: 'Poppins', sans-serif;
    background-color: #eeeefc;
}

.container {
    max-width: 800px;
    margin: auto;
    padding: 20px;
    background-color: #fff; /* White background for container */
    border-radius: 8px; /* Rounded corners */
    box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1); /* Box shadow for depth */
}

h2 {
    margin-bottom: 20px;
    font-weight: 600; /* Bold font weight */
}

.form-control {
    margin-bottom: 15px;
}

.form-control.address {
    min-height: 100px;
}

.form-control.short {
    max-width: 300px;
}

.btn-primary {
    background-color: #007bff; /* Blue primary button color */
    border-color: #007bff;
}

.btn-outline-primary {
    color: #007bff;
    border-color: #007bff;
}

.btn-primary, .btn-outline-primary {
    font-weight: 600; /* Bold font weight for buttons */
}

/* Alert Styles */
.alert {
    margin-bottom: 20px;
    border-radius: 8px; /* Rounded corners */
}

.alert-warning {
    background-color: #ffc107; /* Yellow warning background color */
    border-color: #ffc107;
    color: #000; /* Black text color */
}

.alert-success {
    background-color: #28a745; /* Green success background color */
    border-color: #28a745;
    color: #fff; /* White text color */
}

/* Offset Styles */
.offset-sm-3 {
    margin-left: 25%; /* Offset for medium devices */
}

/* Form Layout */
.row {
    display: flex;
    flex-wrap: wrap;
}

.col-sm-3 {
    flex: 0 0 25%; /* 25% width for small devices */
}

.col-sm-6 {
    flex: 0 0 50%; /* 50% width for small devices */
}

/* Responsive Button Group */
.d-grid {
    gap: 10px;
}

/* Small devices (landscape phones, 576px and up) */
@media (min-width: 576px) {
    .row {
        flex-wrap: nowrap; /* Prevent wrapping */
    }

    .col-sm-3 {
        flex: 0 0 33.3333%; /* 33.3333% width for medium devices */
    }

    .col-sm-6 {
        flex: 0 0 66.6666%; /* 66.6666% width for medium devices */
    }
}

    </style>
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
    <ul class="nav">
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
            <a href="adminreq.php">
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

    <div class="container my-5">
        <h2>Update School</h2>

        <?php
        if (!empty($errorMessage)) {
            echo "
            <div class='alert alert-warning alert-dismissible fade show' role='alert'>
                <strong>$errorMessage</strong>
                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
            </div>
            ";
        }
        ?>

        <form method="post">
            <input type="hidden" name="sch_id" value="<?php echo htmlspecialchars($sch_id); ?>">
            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Name</label>
                <div class="col-sm-6">
                    <input type="text" name="sch_name" class="form-control" value="<?php echo htmlspecialchars($sch_name); ?>">
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Email</label>
                <div class="col-sm-6">
                    <input type="email" name="sch_email" class="form-control short" value="<?php echo htmlspecialchars($sch_email); ?>">
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Phone</label>
                <div class="col-sm-6">
                    <input type="text" name="sch_pnumber" class="form-control short" value="<?php echo htmlspecialchars($sch_pnumber); ?>">
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Address</label>
                <div class="col-sm-6">
                    <textarea name="sch_address" class="form-control address"><?php echo htmlspecialchars($sch_address); ?></textarea>
                </div>
            </div>
            
            <div class="row mb-3">
                <div class="col-sm-6 offset-sm-3">
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="submit" class="btn btn-primary me-md-2">Submit</button>
                        <a class="btn btn-outline-primary" href="indexsch.php" role="button">Cancel</a>
                    </div>
                </div>
            </div>

            <?php
            if (!empty($successMessage)) {
                echo "
                <div class='offset-sm-3 col-sm-6'>
                    <div class='alert alert-success alert-dismissible fade show' role='alert'>
                        <strong>$successMessage</strong>
                        <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                    </div>
                </div>
                ";
            }
            ?>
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

    /*let btn = document.querySelector('#btn')
    let sidebar = document.querySelector('.sidebar')

    btn.onclick = function () {
        sidebar.classList.toggle('active'); 
    } */ 
</script>
</body>
</html>