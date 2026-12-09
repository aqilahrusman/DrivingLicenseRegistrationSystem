<?php
// Start PHP session and include database connection
session_start();

$servername = "localhost";
$serverid = "root";
$password = "";
$databasename = "drivedb";

// Establish connection
$conn = mysqli_connect($servername, $serverid, $password, $databasename);
if (mysqli_connect_errno()) {
    echo "Database Connection Error: " . mysqli_connect_error();
    exit();
}

// Check if session variables are set (assuming stud_email is set after login)
if (isset($_SESSION['stud_email'])) {
    // Retrieve student data from database based on session email
    $stud_email = $_SESSION['stud_email']; // Replace with session variable after login
    $sql = "SELECT * FROM student WHERE stud_email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $stud_email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    // Fetch student data
    if ($result->num_rows > 0) {
        $student = $result->fetch_assoc();
    } else {
        // Handle case where no student found with given email
        echo "Student not found";
        exit();
    }
} else {
    // Redirect to login page if session variable not set
    header("Location: indexnew.php"); // Replace with your login page URL
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Dashboard - Profile Edit</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;700&display=swap" rel="stylesheet">
<style type="text/css">
    body {
        background: #f7f7ff;
        margin-top: 20px;
        font-family: 'Poppins', sans-serif;
    }
    .card {
        position: relative;
        display: flex;
        flex-direction: column;
        min-width: 0;
        word-wrap: break-word;
        background-color: #fff;
        background-clip: border-box;
        border: 0 solid transparent;
        border-radius: .25rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 2px 6px 0 rgb(218 218 253 / 65%), 0 2px 6px 0 rgb(206 206 238 / 54%);
    }
    .me-2 {
        margin-right: .5rem!important;
    }
    .main-container {
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    .main-cards {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-around;
    }
    .main-cards .card {
        width: calc(50% - 2rem); /* Adjust width and margin as needed */
        margin: 1rem;
        padding: 1rem;
        text-align: center;
    }
    .card-inner {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        height: 100%;
    }
    .material-icons-outlined {
        font-size: 2rem;
    }
    .dashboard-header {
        background: #4e73df;
        color: white;
        padding: 20px;
        text-align: center;
        font-size: 1.5rem;
        font-weight: bold;
        margin-bottom: 50px; /* Adjust this value */
    }
    .card-number {
        font-size: 2rem;
        font-weight: bold;
        margin-top: 0.5rem;
    }

</style>
</head>
<body>
<div class="container">
    <div class="dashboard-header">
        Dashboard
    </div>

    <div class="main-body">
        <div class="row">
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex flex-column align-items-center text-center">
                            <img src="images/<?php echo $student['stud_photo']; ?>" alt="Profile Photo" class="rounded-circle p-1 bg-primary" width="110">
                            <div class="mt-3">
                                <h4><?php echo $student['stud_fname']; ?></h4>
                                <p class="text-secondary mb-1">Student</p>
                            </div>
                        </div>
                        <hr class="my-4">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                                <h6 class="mb-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-twitter me-2 icon-inline text-info"><path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"></path></svg>Twitter
                                </h6>
                                <span class="text-secondary">@imklsetapakofficial</span>
                            </li>
                            <br>
                            <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                                <h6 class="mb-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-instagram me-2 icon-inline text-danger"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>Instagram
                                </h6>
                                <span class="text-secondary">@imklsetapakofficial</span>
                            </li>
                            <br>
                            <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                                <h6 class="mb-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-facebook me-2 icon-inline text-primary"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg>Facebook
                                </h6>
                                <span class="text-secondary">IMKL Setapak</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-sm-3">
                                <h6 class="mb-0">Full Name</h6>
                            </div>
                            <div class="col-sm-9 text-secondary">
                                <input type="text" class="form-control" value="<?php echo $student['stud_fname']; ?>">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-sm-3">
                                <h6 class="mb-0">Email</h6>
                            </div>
                            <div class="col-sm-9 text-secondary">
                                <input type="text" class="form-control" value="<?php echo $student['stud_email']; ?>">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-sm-3">
                                <h6 class="mb-0">Phone</h6>
                            </div>
                            <div class="col-sm-9 text-secondary">
                                <input type="text" class="form-control" value="<?php echo $student['stud_pnumber']; ?>">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-sm-3">
                                <h6 class="mb-0">Mobile</h6>
                            </div>
                            <div class="col-sm-9 text-secondary">
                                <input type="text" class="form-control" value="<?php echo $student['stud_pnumber']; ?>">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-sm-3">
                                <h6 class="mb-0">Address</h6>
                            </div>
                            <div class="col-sm-9 text-secondary">
                                <input type="text" class="form-control" value="<?php echo $student['stud_address']; ?>">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col-sm-6">
                        <div class="card">
                            <div class="card-body">
                                <main class="main-container">
                                    <div class="main-cards">
                                        <div class="card-inner">
                                            <p class="text-primary">REQUESTS</p>
                                            <span class="card-number">250</span> <!-- Replace with dynamic value -->
                                        </div>
                                    </div>
                                </main>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="card">
                            <div class="card-body">
                                <main class="main-container">
                                    <div class="main-cards">
                                        <div class="card-inner">
                                            <p class="text-primary">The journey of a thousand miles<br>begins with a single step.<br>- Lao Tzu</p>
                                        </div>
                                    </div>
                                </main>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> 
</div>
<script src="https://code.jquery.com/jquery-1.10.2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
