<?php
session_start();
$servername = "localhost";
$serverid = "root";
$password = "";
$databasename = "drivedb";

$conn = mysqli_connect($servername, $serverid, $password, $databasename);
if (mysqli_connect_errno()) {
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

// Fetch the total number of students
$sql_total_students = "SELECT COUNT(*) AS total_students FROM student";
$result_total_students = $conn->query($sql_total_students);
$row_total_students = $result_total_students->fetch_assoc();
$total_students = $row_total_students['total_students'];

// Fetch the total number of pending requests
$sql_total_pending_requests = "SELECT COUNT(*) AS total_pending_requests FROM request WHERE status = 'pending'";
$result_total_pending_requests = $conn->query($sql_total_pending_requests);
$row_total_pending_requests = $result_total_pending_requests->fetch_assoc();
$total_pending_requests = $row_total_pending_requests['total_pending_requests'];

// Fetch the total number of classes
$sql_total_classes = "SELECT COUNT(*) AS total_classes FROM class";
$result_total_classes = $conn->query($sql_total_classes);

// Error handling for query execution
if (!$result_total_classes) {
    die("Query error: " . $conn->error);
}

$row_total_classes = $result_total_classes->fetch_assoc();

if ($row_total_classes) {
    $total_classes = $row_total_classes['total_classes'];
} else {
    $total_classes = 0; // Default value or handle error condition
}

// Fetch the total number of schools
$sql_total_schools = "SELECT COUNT(*) AS total_schools FROM school";
$result_total_schools = $conn->query($sql_total_schools);
$row_total_schools = $result_total_schools->fetch_assoc();
$total_schools = $row_total_schools['total_schools'];

// Fetch the total number of students registered in each class
$sql_class_student_count = "
    SELECT class.class_name, COUNT(request.stud_id) AS student_count
    FROM class
    LEFT JOIN request ON class.class_id = request.class_id
    GROUP BY class.class_name";
$result_class_student_count = $conn->query($sql_class_student_count);

// Error handling for query execution
if (!$result_class_student_count) {
    die("Query error: " . $conn->error);
}

$class_student_data = [];
while ($row = $result_class_student_count->fetch_assoc()) {
    $class_student_data[] = $row;
}

// Encode the data to JSON format for use in JavaScript
$class_student_data_json = json_encode($class_student_data);


$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Admin Dashboard</title>

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="dbstyle.css">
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
    <ul>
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
    <div class="grid-container">

      <!-- Header -->
      <header class="header">
        <div class="header-left">
          <p class="font-weight-bold"><h2>DASHBOARD</h2></p>
        </div>
      </header>
      <!-- End Header -->

      <!-- Main -->
      <main class="main-container">
        <div class="main-cards">
          <div class="card">
            <div class="card-inner">
              <p class="text-primary">TOTAL STUDENTS</p>
              <span class="material-icons-outlined text-blue">person</span>
            </div>
            <span class="text-primary font-weight-bold"><?php echo $total_students; ?></span>
          </div>

          <div class="card">
            <div class="card-inner">
              <p class="text-primary">PENDING REQUESTS</p>
              <span class="material-icons-outlined text-orange">hourglass_empty</span>
            </div>
            <span class="text-primary font-weight-bold"><?php echo $total_pending_requests; ?></span>
          </div>

        <div class="card">
        <div class="card-inner">
            <p class="text-primary">TOTAL SCHOOLS</p>
            <span class="material-icons-outlined text-green">account_balance</span>
        </div>
        <span class="text-primary font-weight-bold"><?php echo $total_schools; ?></span>
        </div>

        <div class="card">
        <div class="card-inner">
            <p class="text-primary">TOTAL CLASSES</p>
            <span class="material-icons-outlined text-red">class</span>
        </div>
        <span class="text-primary font-weight-bold"><?php echo $total_classes; ?></span>
        </div>

        </div>

        <div id="bar-chart">
            <canvas id="myBarChart"></canvas>
        </div>

    </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/apexcharts/3.35.3/apexcharts.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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

        // Pass PHP data to JavaScript
        const classStudentData = <?php echo $class_student_data_json; ?>;

        // Prepare data for the bar chart
        const labels = classStudentData.map(item => item.class_name);
        const data = classStudentData.map(item => item.student_count);

        const ctx = document.getElementById('myBarChart').getContext('2d');
        const myBarChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Number of Students',
                    data: data,
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    borderColor: 'rgba(75, 192, 192, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
  </body>
</html>
