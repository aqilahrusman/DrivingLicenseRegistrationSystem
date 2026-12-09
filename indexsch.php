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
    <title>School</title>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">   
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
     
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,600,700&display=swap" rel="stylesheet">
    
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet"> 
    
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
    body {
        background-color: #eeeefc; /* Soft blue background */
        font-family: 'Poppins', sans-serif;
        margin: 0;
        padding: 0;
    }
    .main-container {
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
    .add-school-btn {
        margin-bottom: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .edit-btn, .delete-btn {
        color: #fff; /* Set text color to white */
    }
    .edit-btn {
        background-color: #007bff; /* Blue background color for edit button */
    }
    .edit-btn:hover {
        background-color: #0056b3; /* Darker blue on hover */
    }
    .delete-btn {
        background-color: #dc3545; /* Red background color for delete button */
    }
    .delete-btn:hover {
        background-color: #c82333; /* Darker red on hover */
    }
    th {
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
    td, th {
        text-align: center; /* Center-align the text in both table headers and cells */
    }
    /* Search Bar Styling */
    .search-bar {
        margin-bottom: 20px;
        display: flex;
        justify-content: flex-end;
        padding-right: 15px;
        position: relative;
        max-width: 100%; /* Ensures the search bar doesn't overflow on smaller screens */
    }

    .search-bar input {
        width: 100%; /* Make the input box take full width */
        max-width: 300px; /* Limit the maximum width for larger screens */
        padding-right: 30px;
    }

    .search-bar .fa-search {
        position: absolute;
        right: 20px; /* Adjust the position of the search icon */
        top: 50%;
        transform: translateY(-50%);
        color: #aaa;
    }

    @media (max-width: 768px) {
        .search-bar input {
            max-width: 70%; /* Adjust width for medium screens */
        }
    }

    @media (max-width: 480px) {
        .search-bar input {
            max-width: 90%; /* Adjust width for smaller screens */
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

   <div class="main-content">
    <div class="container my-5">
        <h2><b>List of Schools</b></h2>
        <div class="add-school-btn">
            <!-- Search Bar -->
            <div class="search-bar">
                <input type="text" id="searchInput" class="form-control" placeholder="Search by School ID..." oninput="searchSchool()">
                <i class="fas fa-search"></i>
            </div>
            <a class="btn btn-primary" href="createsch.php" role="button">Add School</a>
        </div>
        <div class="table-responsive box">
            <table class="table table-striped" id="schoolTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th class="address-column">Address</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $connection = mysqli_connect($servername, $serverid, $password, $databasename);
                    if (!$connection) {
                        die("Database Connection Error: " . mysqli_connect_error());
                    }

                    // Read all rows from the database table
                    $sql = "SELECT * FROM school";
                    $result = mysqli_query($connection, $sql);

                    if(!$result){
                        die("Query Error: " . mysqli_error($connection));
                    }

                    // Read data from each row
                    while($row = $result->fetch_assoc()){
                        echo "
                        <tr>
                            <td>{$row['sch_id']}</td>
                            <td>{$row['sch_name']}</td>
                            <td>{$row['sch_email']}</td>
                            <td>{$row['sch_pnumber']}</td>
                            <td class='address-column'>{$row['sch_address']}</td>
                            <td>{$row['sch_created_at']}</td>
                            <td>
                                <a class='btn btn-primary btn-sm edit-btn' href='editsch.php?sch_id={$row['sch_id']}'>Edit</a>
                                <a class='btn btn-danger btn-sm delete-btn' href='deletesch.php?sch_id={$row['sch_id']}' onclick='return confirm(\"Are you sure you want to delete this record?\")'>Delete</a>
                            </td>
                        </tr>
                        ";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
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

    function searchSchool() {
        let input = document.getElementById('searchInput');
        let filter = input.value.toLowerCase();
        let table = document.getElementById('schoolTable');
        let tr = table.getElementsByTagName('tr');

        for (let i = 1; i < tr.length; i++) {
            let td = tr[i].getElementsByTagName('td')[0]; // Column index for School ID
            if (td) {
                let txtValue = td.textContent || td.innerText;
                if (txtValue.toLowerCase().indexOf(filter) > -1) {
                    tr[i].style.display = "";
                } else {
                    tr[i].style.display = "none";
                }
            }       
        }
    }
</script>
</body>
</html>
