<?php
session_start();
$servername = "localhost";
$serverid = "root";
$password = "";
$databasename = "drivedb";

$conn = mysqli_connect($servername, $serverid, $password, $databasename);
if(mysqli_connect_errno()) {
    // Display error
    echo "Database Connection Error" . mysqli_connect_error();
    exit();
}

// Check if user is logged in
if (!isset($_SESSION['stud_email'])) {
    header("Location: indexnew.php");
    exit();
}

// Get the email from session
$email = $_SESSION['stud_email'];


// Fetch the user's first name from the database
$sql = "SELECT stud_fname,stud_lname, stud_photo FROM student WHERE stud_email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

// Check if user exists in the database
if ($result->num_rows === 1) {
    $row = $result->fetch_assoc();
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
    $image = "images/defpage.jpg"; // Fallback to a default image if the specified one doesn't exist
}



// Close the connection
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Multi-Step Form</title>
    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,600,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styleregister.css">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet"> <!-- url for icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css"/>
    <link rel="stylesheet" href="pricingstyle.css">
    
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
            <a href= "pricing.php" class="active">
                <i class="bx bx-home"></i>
                <span class="nav-item">Main Page</span>
                </a>
            <span class="tooltip">Main Page</span>
        </li>
         <li>
            <a href= "regindex.php"  >
                <i class="bx bxs-food-menu"></i>
                <span class="nav-item">Class Registration</span>
            </a>
            <span class="tooltip">Class Registration</span>
        </li>
        <li>
            <a href= "prsnlinfo.php">
                <i class="bx bx-body"></i>
                <span class="nav-item">Personal Info</span>
            </a>
            <span class="tooltip">Personal Info</span>
        </li>
        <li>
            <a href="ebook.php">
                <i class="bx bxs-food-menu"></i>
                <span class="nav-item">E-book</span>
            </a>
            <span class="tooltip">E-book</span>
        </li>
          <li>
            <a href="request_page.php">
                <i class="bx bx-revision"></i>
                <span class="nav-item">Request Status</span>
            </a>
            <span class="tooltip">Request Status</span>
        </li>
        <li>
            <a href="index.php">
                <i class="bx bxs-log-out"></i>
                <span class="nav-item">Log Out</span>
            </a>
            <span class="tooltip">Log Out</span>
        </li>

    </ul>
</div>

    <div class="main-content">


<?php include 'fetch_data.php'; ?>


<form id="multiStepForm" enctype="multipart/form-data">
    <!-- Step 1: Choose Class -->
    <div id="step1" class="step active">
        <h2>Choose Class</h2>
        <label for="classSelection">Class:</label>
        <select id="classSelection" name="class_id" onchange="fillClassDetails()">
            <option value="">Select a class</option>
            <?php foreach ($classes as $class): ?>
                <option value="<?php echo $class['class_id']; ?>"
                        data-package="<?php echo $class['class_package']; ?>"
                        data-name="<?php echo $class['class_name']; ?>"
                        data-price="<?php echo $class['class_price']; ?>">
                    <?php echo $class['class_name']; ?>
                </option>
            <?php endforeach; ?>
        </select>
        <div>
            <label for="classPackage">Class Package:</label>
            <input type="text" id="classPackage" readonly>
        </div>
        <div>
            <label for="className">Class Name:</label>
            <input type="text" id="className" readonly>
        </div>
        <div>
            <label for="classPrice">Class Price:</label>
            <input type="text" id="classPrice" readonly>
        </div>
        <button type="button" onclick="validateStep(1)">Next</button>
    </div>

    <!-- Step 2: Choose School -->
    <div id="step2" class="step">
        <h2>Choose School</h2>
        <div id="schoolContainer">
            <?php foreach ($schools as $school): ?>
                <div class="school-option" onclick="selectSchool('<?php echo $school['sch_id']; ?>')">
                    <input type="hidden" name="sch_id" value="<?php echo $school['sch_id']; ?>">
                    <label><b><?php echo $school['sch_name']; ?></b></label>
                    <p><?php echo $school['sch_address']; ?></p>
                    <p><?php echo $school['sch_pnumber']; ?></p>
                </div>
            <?php endforeach; ?>
        </div>
        <button type="button" onclick="prevStep(1)">Back</button>
        <button type="button" onclick="validateStep(2)">Next</button>
    </div>

    <!-- Step 3: Upload Document -->
    <div id="step3" class="step">
        <h2>Upload Document</h2>
        <label for="docPhoto">Upload Document Photo:</label>
        <input type="file" id="docPhoto" name="doc_photo">
        <button type="button" onclick="prevStep(2)">Back</button>
        <button type="button" onclick="validateStep(3)">Next</button>
    </div>

<!-- Step 4: Payment -->
<div id="step4" class="step">
    <h2>Payment</h2>
    <div>
        <label for="cardHolderName">Card Holder Name:</label>
        <input type="text" id="cardHolderName" name="card_holder_name">
    </div>
    <div>
        <label for="cardNumber">Card Number:</label>
        <input type="text" id="cardNumber" name="card_number">
    </div>
    <div class="expiry-container">
        <div class="expiry-item">
            <label for="expiryMonth">Expiration Month:</label>
            <select id="expiryMonth" name="expiry_month">
                <?php for ($m = 1; $m <= 12; $m++): ?>
                    <option value="<?php echo $m; ?>"><?php echo $m; ?></option>
                <?php endfor; ?>
            </select>
        </div>
        <div class="expiry-item">
            <label for="expiryYear">Expiration Year:</label>
            <select id="expiryYear" name="expiry_year">
                <?php for ($y = date("Y"); $y <= date("Y") + 10; $y++): ?>
                    <option value="<?php echo $y; ?>"><?php echo $y; ?></option>
                <?php endfor; ?>
            </select>
        </div>
    </div>
    <div>
        <label for="ccvNumber">CCV Number:</label>
        <input type="text" id="ccvNumber" name="ccv_number">
    </div>
    <button type="button" onclick="prevStep(3)">Back</button>
    <button type="button" onclick="validateStep(4)">Next</button>
</div>



<!-- Step 5: Completed -->
<div id="step5" class="step">
    <h2>Completed</h2>
    <div id="invoiceContainer" class="invoice-box">
        <div class="box-content">
            <div id="confirmationDetails" class="text-center">
                <p><b>Invoice Summary</b></p>
                <div class="invoice-item">
                    <p><strong>Class Name:</strong> <span id="confirmClassName"></span></p>
                </div>
                <div class="invoice-item">
                    <p><strong>Class Price:</strong> RM <span id="confirmClassPrice"></span></p>
                </div>
                <div class="invoice-item">
                    <p><strong>School Name:</strong> <span id="confirmSchoolName"></span></p>
                </div>
                <div class="invoice-item">
                    <p><strong>SST Details:</strong> 8% SST <span id="sstAmount"></span></p>
                </div>
                <div class="invoice-item total">
                    <p><strong>Total Payment (including SST):</strong> RM <span id="totalAmount"></span></p>
                </div>
            </div>
        </div>
    </div>
    <button type="button" onclick="prevStep(4)">Back</button>
    <button type="button" onclick="submitForm()">Submit</button>
</div>



<div id="popupMessage" class="popup">
    <div class="popup-content">
        <p id="popupContent"></p>
        <button onclick="closePopup()">Close</button>
    </div>
</div>

<script>
    let btn = document.querySelector('#btn')
    let sidebar = document.querySelector('.sidebar')

    btn.onclick = function () {
        sidebar.classList.toggle('active');
    };
</script>


<script src="scriptregister.js"></script>
</body>
</html>






