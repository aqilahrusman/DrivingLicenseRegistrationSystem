<?php
session_start();
include 'driveconnect.php';

// Get the email from session
$email = $_SESSION['admin_email'];
$admin_id = $_SESSION['admin_id'];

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
include 'driveconnect.php'; // Make sure this file contains the code to connect to your database

// Check if admin is logged in
$admin_id = $_SESSION['admin_id'];

// Fetch all requests
$sql = "SELECT 
            r.request_id, 
            r.stud_id,
            s.stud_fname,
            s.stud_lname, 
            s.stud_email, 
            r.request_date 
        FROM request r
        JOIN student s ON r.stud_id = s.stud_id
        WHERE r.status = 'pending'";
$result = $conn->query($sql);
?>


<!DOCTYPE html>
<html lang="en">
<link rel="stylesheet" href="reqstyle.css">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,600,700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    
   
    <title>Request Students</title>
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
            <a href="request.php" class = "active">
                <i class="bx bx-alarm"></i>
                <span class="nav-item">Tasks</span>
            </a>
        </li>
        <li>
            <a href="indexnew.php" class = "active">
                <i class="bx bxs-log-out"></i>
                <span class="nav-item">Log Out</span>
            </a>
            <span class="tooltip">Log Out</span>
        </li>
    </ul>
</div>

    <div class="main-content">
        <h2><b>List of Request</b></h2>

         <!-- Search Bar -->
        <div class="search-bar">
            <input type="text" id="searchInput" class="form-control" placeholder="Search by Request ID...">
            <i class="fa fa-search"></i>
        </div>
        
        <div class="table-responsive box">
            <table id="requestTable" class="table table-striped">
                <thead>
                    <tr>
                        <th>ㅤRequest ID</th>
                        <th>ㅤㅤFirst Name</th>
                        <th>ㅤㅤLast Name</th>
                        <th>ㅤㅤㅤㅤㅤㅤㅤEmail</th>
                        <th>ㅤㅤㅤㅤDate</th>
                        <th>ㅤㅤㅤㅤㅤAction</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['request_id']); ?></td>
                    <td><?php echo htmlspecialchars($row['stud_fname']); ?></td>
                    <td><?php echo htmlspecialchars($row['stud_lname']); ?></td>
                    <td><?php echo htmlspecialchars($row['stud_email']); ?></td>
                    <td><?php echo htmlspecialchars($row['request_date']); ?></td>
                    <td>
                        <button class='btn btn-primary btn-sm approve-btn' data-request-id="<?php echo htmlspecialchars($row['request_id']); ?>">Approve</button>
                        <a class='btn btn-danger btn-sm reject-btn' data-request-id="<?php echo htmlspecialchars($row['request_id']); ?>" href="#">Reject</a>
                        <a class='btn btn-warning btn-sm view-btn' href="adminreq.php?request_id=<?php echo $row['request_id']; ?>"style="color: white;">View</a>
                    </td>
                </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // Approve button click handler
        $(document).on('click', '.approve-btn', function () {
            const requestId = $(this).data('request-id');
            $.ajax({
                type: 'POST',
                url: 'approve_request.php',
                data: { request_id: requestId },
                success: function (response) {
                    alert(response.message);
                    if (response.success) {
                        location.reload();
                    }
                },
                error: function () {
                    alert('An error occurred while processing the request.');
                }
            });
        });

        document.querySelectorAll('.reject-btn').forEach(button => {
            button.addEventListener('click', function(event) {
                event.preventDefault();
                let requestId = this.getAttribute('data-request-id');

                // Create a custom modal for entering rejection reason
                let modalContent = `
                    <div style="padding: 20px;">
                        <p style="color: white;">Please enter the reason for rejection:</p>
                        <textarea id="rejection-reason" style="width: 100%; height: 100px;"></textarea>
                        <div style="text-align: right; margin-top: 10px;">
                            <button id="confirm-rejection-btn" style="padding: 8px 20px; background-color: #007bff; color: #fff; border: none; cursor: pointer;">Confirm</button>
                            <button id="cancel-rejection-btn" style="padding: 8px 20px; background-color: #dc3545; color: #fff; border: none; cursor: pointer; margin-left: 10px;">Cancel</button>
                        </div>
                    </div>
                `;

                // Create a modal overlay
                let modalOverlay = document.createElement('div');
                modalOverlay.style.position = 'fixed';
                modalOverlay.style.top = '0';
                modalOverlay.style.left = '0';
                modalOverlay.style.width = '100%';
                modalOverlay.style.height = '100%';
                modalOverlay.style.backgroundColor = 'rgba(0, 0, 0, 0.5)';
                modalOverlay.style.display = 'flex';
                modalOverlay.style.justifyContent = 'center';
                modalOverlay.style.alignItems = 'center';
                modalOverlay.style.zIndex = '1000';
                modalOverlay.innerHTML = modalContent;
                document.body.appendChild(modalOverlay);

                // Handle confirm button click
                document.getElementById('confirm-rejection-btn').addEventListener('click', function() {
                    let reason = document.getElementById('rejection-reason').value.trim();
                    if (reason) {
                        $.ajax({
                            type: 'POST',
                            url: 'reject_request.php',
                            data: { request_id: requestId, rejection_reason: reason },
                            dataType: 'json',
                            success: function(response) {
                                alert(response.message);
                                if (response.success) {
                                    location.reload();
                                }
                            }
                        });
                        closeModal();
                    } else {
                        alert('Please enter a reason for rejection.');
                    }
                });

                // Handle cancel button click
                document.getElementById('cancel-rejection-btn').addEventListener('click', function() {
                    closeModal();
                });

                // Function to close the modal
                function closeModal() {
                    document.body.removeChild(modalOverlay);
                }
            });
        });

        // Search functionality
        document.getElementById('searchInput').addEventListener('keyup', function() {
            let input = this.value.toLowerCase();
            let table = document.getElementById('requestTable');
            let tr = table.getElementsByTagName('tr');

            for (let i = 1; i < tr.length; i++) { // Start from 1 to skip the header row
                let td = tr[i].getElementsByTagName('td')[0]; // Column index for Request ID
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
