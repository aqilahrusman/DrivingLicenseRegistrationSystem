<?php
session_start();
include 'driveconnect.php'; // Make sure this file contains the code to connect to your database

// Check if admin is logged in
$stud_id = $_SESSION['stud_id'];
$email = $_SESSION['stud_email'];

$sql = "SELECT 
            r.request_id, 
            c.class_name, 
            c.class_price,
            s.sch_name, 
            r.request_date,
            r.status 
        FROM request r
        JOIN class c ON r.class_id = c.class_id
        JOIN school s ON r.sch_id = s.sch_id
        WHERE r.stud_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $stud_id);
$stmt->execute();
$result = $stmt->get_result();

// Fetch the user's first name from the database
$sqlstudent = "SELECT stud_fname,stud_lname, stud_photo FROM student WHERE stud_email = ?";
$stmtstudent = $conn->prepare($sqlstudent);
$stmtstudent->bind_param("s", $email);
$stmtstudent->execute();
$resultstudent = $stmtstudent->get_result();

// Check if user exists in the database
if ($resultstudent->num_rows === 1) {
    $row = $resultstudent->fetch_assoc();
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
$stmtstudent->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Request</title>
    <link rel="stylesheet" href="pslstyle.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,600,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
        body {
            background-color: #eeeefc; /* Soft blue background */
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

        .add-school-btn {
            margin-bottom: 20px;
        }

        .edit-btn, .delete-btn {
            background-color: white;
            color: #000;
            border: 1px solid #000;
        }

        .edit-btn:hover, .delete-btn:hover {
            background-color: #f8f9fa;
            color: #000;
        }

        th {
            text-align: center;
        }

        .edit-btn, .delete-btn {
            background-color: white;
            color: #000;
            border: 1px solid #e9e9e9; /* Change border color to grey */
        }

        .edit-btn:hover, .delete-btn:hover {
            background-color: #f8f9fa;
            color: #000;
            border: 1px solid #e9e9e9; /* Change border color to grey on hover */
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

        /* Your CSS here */
        .search-bar {
            margin-bottom: 20px;
            display: flex;
            justify-content: flex-end;
            padding-right: 15px;
            position: relative;
        }

        .search-bar input {
            width: 50%; /* Set a balanced width */
            max-width: 300px; /* Maximum width for larger screens */
            padding: 8px 10px; /* Adjust padding for a comfortable height */
            height: 40px; /* Set a specific height */
            box-sizing: border-box; /* Ensure padding is included in the element's total width and height */
        }

        .search-bar .fa-search {
            position: absolute;
            right: 25px; /* Adjust the position of the icon */
            top: 50%;
            transform: translateY(-50%);
            color: #aaa; /* Icon color */
        }

        @media (max-width: 768px) {
            .search-bar input {
                width: 70%;
            }
        }

        @media (max-width: 480px) {
            .search-bar input {
                width: 90%;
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
            <p class="bold"><?php echo $stud_fname; ?></p>
            <p class="bold"><?php echo $stud_lname; ?></p>
            <p>Student</p>
        </div>
    </div>
    <ul>
        <li>
            <a href="pricing.php" class="active">
                <i class="bx bx-home"></i>
                <span class="nav-item">Main Page</span>
            </a>
            <span class="tooltip">Main Page</span>
        </li>
        <li>
            <a href="prsnlinfo.php">
                <i class="bx bx-body"></i>
                <span class="nav-item">Personal Info</span>
            </a>
            <span class="tooltip">Personal Info</span>
        </li>
        <li>
            <a href="register_page.php">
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
    <h2><b>My Request</b></h2>

    <!-- Search Bar -->
    <div class="search-bar">
        <input type="text" id="searchInput" class="form-control" placeholder="Search by Request ID...">
        <i class="fa fa-search"></i>
    </div>

    <div class="table-responsive box">
        <table class="table table-striped" id="requestTable">
            <thead>
            <tr>
                <th>Request ID</th>
                <th>Class Name</th>
                <th>School Name</th>
                <th>Total Payment</th>
                <th>Request Date</th>
                <th>Status</th>
            </tr>
            </thead>
            <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <?php
                // Calculate total payment
                $class_price = $row['class_price'];
                $total_payment = $class_price + ($class_price * 0.08);
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['request_id']); ?></td>
                    <td><?php echo htmlspecialchars($row['class_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['sch_name']); ?></td>
                    <td>RM <?php echo htmlspecialchars(number_format($total_payment, 2)); ?></td>
                    <td><?php echo htmlspecialchars($row['request_date']); ?></td>
                    <td><?php echo htmlspecialchars($row['status']); ?></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>

        <script>
            let btn = document.querySelector('#btn');
            let sidebar = document.querySelector('.sidebar');

            btn.onclick = function () {
                sidebar.classList.toggle('active');
            };

            // Search functionality
            document.getElementById('searchInput').addEventListener('keyup', function() {
                let input = this.value.toLowerCase();
                let table = document.getElementById('requestTable');
                let tr = table.getElementsByTagName('tr');

                for (let i = 1; i < tr.length; i++) { // Start from 1 to skip the header row
                    let td = tr[i].getElementsByTagName('td')[0]; // Column index 0 for Request ID
                    if (td) {
                        let txtValue = td.textContent || td.innerText;
                        if (txtValue.toLowerCase().indexOf(input) > -1) {
                            tr[i].style.display = '';
                        } else {
                            tr[i].style.display = 'none';
                        }
                    }
                }
            });
        </script>
    </div>
</div>
</body>
</html>

<script>
    let btn = document.querySelector('#btn');
    let sidebar = document.querySelector('.sidebar');

    btn.onclick = function () {
        sidebar.classList.toggle('active');
    };
</script>

<?php
$stmt->close();
$conn->close();
?>
