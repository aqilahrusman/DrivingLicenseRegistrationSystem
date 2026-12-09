<?php
session_start();
include "driveconnect.php";

if (!isset($_SESSION['stud_email'])) {
    header("Location: indexnew.php");
    exit();
}

// Get the email from session
$email = $_SESSION['stud_email'];

// Fetch the student's data from the database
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

// Fetch the total number of pending requests
$sql_total_pending_requests = "SELECT COUNT(*) AS total_pending_requests FROM request WHERE status = 'pending' AND stud_id = ?";
$stmt_total_pending_requests = $conn->prepare($sql_total_pending_requests);
$stmt_total_pending_requests->bind_param("i", $stud_id);
$stmt_total_pending_requests->execute();
$result_total_pending_requests = $stmt_total_pending_requests->get_result();
$row_total_pending_requests = $result_total_pending_requests->fetch_assoc();
$total_pending_requests = $row_total_pending_requests['total_pending_requests'];

$sql_total_approved_requests = "SELECT COUNT(*) AS total_approved_requests FROM request WHERE status = 'Approved' AND stud_id = ?";
$stmt_total_approved_requests = $conn->prepare($sql_total_approved_requests);
$stmt_total_approved_requests->bind_param("i", $stud_id);
$stmt_total_approved_requests->execute();
$result_total_approved_requests = $stmt_total_approved_requests->get_result();
$row_total_approved_requests = $result_total_approved_requests->fetch_assoc();
$total_approved_requests = $row_total_approved_requests['total_approved_requests'];

$sql_total_reject_requests = "SELECT COUNT(*) AS total_reject_requests FROM request WHERE status = 'Rejected' AND stud_id = ?";
$stmt_total_reject_requests = $conn->prepare($sql_total_reject_requests);
$stmt_total_reject_requests->bind_param("i", $stud_id);
$stmt_total_reject_requests->execute();
$result_total_reject_requests = $stmt_total_reject_requests->get_result();
$row_total_reject_requests = $result_total_reject_requests->fetch_assoc();
$total_reject_requests = $row_total_reject_requests['total_reject_requests'];

$sql_school_student_count = "
    SELECT school.sch_name, COUNT(request.stud_id) AS student_count
    FROM school
    LEFT JOIN request ON school.sch_id = request.sch_id
    GROUP BY school.sch_name";
$result_school_student_count = $conn->query($sql_school_student_count);

// Error handling for query execution
if (!$result_school_student_count) {
    die("Query error: " . $conn->error);
}

$school_student_data = [];
while ($row = $result_school_student_count->fetch_assoc()) {
    $school_student_data[] = $row;
}

// Encode the data to JSON format for use in JavaScript
$school_student_data_json = json_encode($school_student_data);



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
    <div class="grid-container">

      <!-- Header -->
      <header class="header">
        <div class="header-left">
          <p class="font-weight-bold"><h2>STUDENT DASHBOARD</h2></p>
        </div>
      </header>
      <!-- End Header -->

      <!-- Main -->
      <main class="main-container">
        <div class="main-cards">
          <div class="card">
            <div class="card-inner">
              <p class="text-primary">PENDING REQUESTS</p>
              <span class="material-icons-outlined text-blue">hourglass_empty</span>
            </div>
            <span class="text-primary font-weight-bold"><?php echo $total_pending_requests; ?></span>
          </div>

          <div class="card">
            <div class="card-inner">
              <p class="text-primary">APPROVED REQUESTS</p>
              <span class="material-icons-outlined text-orange">check_circle</span>
            </div>
            <span class="text-primary font-weight-bold"><?php echo $total_approved_requests; ?></span>
          </div>

        <div class="card">
        <div class="card-inner">
            <p class="text-primary">REJECTED REQUESTS</p>
            <span class="material-icons-outlined text-green">cancel</span>
        </div>
        <span class="text-primary font-weight-bold"><?php echo $total_reject_requests; ?></span>
        </div>

        <div class="card">
    <div class="card-inner">
        <p class="text-primary">DATE & TIME</p>
        <span class="material-icons-outlined text-red">access_time</span>
    </div>
    <span class="text-primary font-weight-bold" id="dateTime"></span>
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
        const schoolStudentData = <?php echo $school_student_data_json; ?>;


        // Prepare data for the bar chart
        const labels = schoolStudentData.map(item => item.sch_name);
        const data = schoolStudentData.map(item => item.student_count);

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

        function updateDateTime() {
        const dateTimeElement = document.getElementById('dateTime');
        const now = new Date();
        const dateString = now.toLocaleDateString();
        const timeString = now.toLocaleTimeString();
        dateTimeElement.textContent = `${dateString} ${timeString}`;
    }

    setInterval(updateDateTime, 1000); // Update every second
    updateDateTime(); // Initial call to set the date and time immediately

    </script>
  </body>
</html>

