
<?php
session_start();
include 'driveconnect.php';

// Get the email from session
$email = $_SESSION['admin_email'];
$admin_id = $_SESSION['admin_id'];


// Fetch all requests

// Fetch the user's data from the database
$sql = "SELECT admin_fname, admin_lname, admin_photo FROM admin WHERE admin_email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $row = $result->fetch_assoc();
    $admin_fname = $row['admin_fname'];
    $admin_lname = $row['admin_lname'];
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

<?php


include "driveconnect.php";

if (isset($_GET['request_id'])) {
    $request_id = $_GET['request_id'];



// Fetch detailed information about the request
    $sql = "SELECT r.request_id, s.*,
            c.class_name, c.class_package, c.class_price, c.class_id,
            sch.sch_name, sch.sch_address, sch.sch_pnumber, sch.sch_id, sch.sch_email,
            r.doc_photo, r.total_payment
            FROM request r
            JOIN student s ON r.stud_id = s.stud_id
            JOIN class c ON r.class_id = c.class_id
            JOIN school sch ON r.sch_id = sch.sch_id
            WHERE r.request_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $request_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        // Display the fetched information here
        ?>

    <?php 
        // Calculate total payment
        $class_price = $row['class_price'];
         $total_payment = $class_price + ($class_price * 0.08);
    ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Information</title>
 <!--   <link rel="stylesheet" href="stylerequest.css"> -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,600,700&display=swap" rel="stylesheet">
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
    height: 1000vh;
    width: 90px; /*80px; */ 
    background-color: #12171e;
    padding: 0.4rem 0.8rem;
    z-index: 1000;
    /*transition: all 0.5s ease; */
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
    left: 90%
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
    opacity: 0 ;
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
    padding-left: 90px; /* Adjust this value to match your sidebar width */
    transition: padding-left 0.5s ease;
    padding: 1rem;
}


.main-content { /* sidebar transition */ 
    position: relative;
    background-color: #eee;
    min-height: 100vh;
    top: 0;
    left: 80px;
    transition: left 0.5s ease;
    width: calc(100%-90px);
    padding: 1rem;
    transition: margin-left 0.5 ease; 
    
.container {
    display: flex;
    justify-content: space-between;
}
        
body {
    background: #f5f5f5;
    margin-top: 20px;
}

.ui-w-80 {
    width : 80px !important;
    height: auto;
}

.btn-default {
    border-color: rgba(24, 28, 33, 0.1);
    background  : rgba(0, 0, 0, 0);
    color       : #4E5155;
}

label.btn {
    margin-bottom: 0;
}

.btn-outline-primary {
    border-color: #26B4FF;
    background  : transparent;
    color       : #26B4FF;
}

.btn {
    cursor: pointer;
}

.text-light {
    color: #babbbc !important;
}

.btn-facebook {
    border-color: rgba(0, 0, 0, 0);
    background  : #3B5998;
    color       : #fff;
}

.btn-instagram {
    border-color: rgba(0, 0, 0, 0);
    background  : #000;
    color       : #fff;
}

.card {
    background-clip: padding-box;
    box-shadow     : 0 1px 4px rgba(24, 28, 33, 0.012);
}

.row-bordered {
    overflow: hidden;
}

.account-settings-fileinput {
    position  : absolute;
    visibility: hidden;
    width     : 1px;
    height    : 1px;
    opacity   : 0;
}

.account-settings-links .list-group-item.active {
    font-weight: bold !important;
}

html:not(.dark-style) .account-settings-links .list-group-item.active {
    background: transparent !important;
}

.account-settings-multiselect~.select2-container {
    width: 100% !important;
}

.light-style .account-settings-links .list-group-item {
    padding     : 0.85rem 1.5rem;
    border-color: rgba(24, 28, 33, 0.03) !important;
}

.light-style .account-settings-links .list-group-item.active {
    color: #4e5155 !important;
}

.material-style .account-settings-links .list-group-item {
    padding     : 0.85rem 1.5rem;
    border-color: rgba(24, 28, 33, 0.03) !important;
}

.material-style .account-settings-links .list-group-item.active {
    color: #4e5155 !important;
}

.dark-style .account-settings-links .list-group-item {
    padding     : 0.85rem 1.5rem;
    border-color: rgba(255, 255, 255, 0.03) !important;
}

.dark-style .account-settings-links .list-group-item.active {
    color: #fff !important;
}

.light-style .account-settings-links .list-group-item.active {
    color: #4E5155 !important;
}

.light-style .account-settings-links .list-group-item {
    padding     : 0.85rem 1.5rem;
    border-color: rgba(24, 28, 33, 0.03) !important;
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

    <div class="main-container light-style flex-grow-1 container-p-y"> 
    
        <div class="card overflow-hidden">
            <div class="row no-gutters row-bordered row-border-light">
                <div class="col-md-3 pt-0">
                    <div class="list-group list-group-flush account-settings-links">
                        <a class="list-group-item list-group-item-action active" data-toggle="list" href="#student-info">Student Info</a>
                        <a class="list-group-item list-group-item-action" data-toggle="list" href="#class-info">Class</a>
                        <a class="list-group-item list-group-item-action" data-toggle="list" href="#school-info">School</a>
                        <a class="list-group-item list-group-item-action" data-toggle="list" href="#document-info">Document</a>
                    </div>
                </div>
                <div class="col-md-9">
                    <div class="tab-content">
                        <div class="tab-pane fade active show" id="student-info">
                            <div class="align-items-center"></div>
                            <hr class="border-light m-0">
                            <div class="card-body">
                                <div class="form-group">
                                    <label class="form-label">Student ID</label>
                                    <input type="text" class="form-control mb-1" value="<?php echo htmlspecialchars($row['stud_id']); ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">First Name</label>
                                    <input type="text" class="form-control mb-1" value="<?php echo htmlspecialchars($row['stud_fname']); ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Last Name</label>
                                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['stud_lname']); ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Identification Card</label>
                                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['stud_mykad']); ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Email</label>
                                    <input type="text" class="form-control mb-1" value="<?php echo htmlspecialchars($row['stud_email']); ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Address</label>
                                    <input type="text" class="form-control mb-1" value="<?php echo htmlspecialchars($row['stud_address']).','. htmlspecialchars($row['stud_passcode']).','. htmlspecialchars($row['stud_state']); ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Phone Number</label>
                                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['stud_pnumber']); ?>" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="class-info">
                            <div class="card-body pb-2">
                                <div class="form-group">
                                    <label class="form-label">Class ID</label>
                                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['class_id']); ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Name</label>
                                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['class_name']); ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Package</label>
                                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['class_package']); ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Price (RM)</label>
                                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['class_price']); ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Total Price (RM)</label>
                                    <input type="text" class="form-control" value="<?php echo htmlspecialchars(number_format($total_payment, 2)); ?>" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="school-info">
                            <div class="card-body pb-2">
                                <div class="form-group">
                                    <label class="form-label">School ID</label>
                                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['sch_id']); ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Name</label>
                                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['sch_name']); ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Email</label>
                                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['sch_email']); ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Phone Number</label>
                                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['sch_pnumber']); ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Address</label>
                                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['sch_address']); ?>" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="document-info">
                        <div class="card-body pb-2">
                        <div class="form-group">
                        <label class="form-label"></label>
                        <?php
                        // Assuming $row['doc_photo'] contains the filename of the photo
                        $photo_filename = htmlspecialchars($row['doc_photo']);
                        $photo_path = 'uploads/' . $photo_filename; // Path to the uploaded photo

                        // Check if the file exists before displaying it
                        if (file_exists($photo_path)) {
                            echo '<img src="' . $photo_path . '" alt="Document Photo" class="img-thumbnail">';
                        } else {
                            echo 'Photo not found.';
                        }
                        ?>
                    </div>

                                    <!-- Display any other document information here -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-right mt-3">
            <button type="button" class="btn btn-primary" onclick="window.history.back();">Back</button>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-1.10.2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.0/dist/js/bootstrap.bundle.min.js"></script>

  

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
<?php
    } else {
        echo "No request found with the given ID.
        '";
    }
} else {
    echo "No request ID provided.";
}