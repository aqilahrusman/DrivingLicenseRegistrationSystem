<?php
session_start();
include "driveconnect.php";


// Query to fetch classes from the database
$sql_classes = "SELECT class_id, class_package, class_name, class_price FROM class";
$result_classes = $conn->query($sql_classes);

// Query to fetch schools from the database
$sql_schools = "SELECT sch_id, sch_name, sch_address, sch_pnumber FROM school";
$result_schools = $conn->query($sql_schools);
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
    $image = 'images/default.jpg'; // Fallback to a default image if the specified one doesn't exist
}



// Close the connection
$stmt->close();
$conn->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
  <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,600,700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="pslstyle.css">
    <title>Responsive Multistep Form Wizard</title>
    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,600,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styleregister.css">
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
                    <input type="hidden" value="<?php echo $school['sch_id']; ?>">
                    <label><b><?php echo $school['sch_name']; ?></b></label>
                    <p><?php echo $school['sch_address']; ?></p>
                    <p><?php echo $school['sch_pnumber']; ?></p>
                </div>
            <?php endforeach; ?>
            <input class="sch_id" type="hidden" name="sch_id">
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
                    <p><strong>School Name:</strong> <span id="confirmSchoolName"></span></p>
                </div>
                <div class="invoice-item">
                    <p><strong>Class Price:</strong> RM <span id="confirmClassPrice"></span></p>
                </div>
                <div class="invoice-item">
                    <p><strong>SST Details:</strong> 8% SST</p>
                </div>
                <div class="invoice-item total">
                    <p><strong>Total Payment (including SST):</strong> RM <span id="confirmTotalPayment"></span></p>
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
        <button onclick="printInvoice()">Print</button>
    </div>
</div>


<script src="scriptregister.js?v=1.1"></script>

<script>
    let btn = document.querySelector('#btn')
    let sidebar = document.querySelector('.sidebar')

    btn.onclick = function () {
        sidebar.classList.toggle('active');
    };
    </script>

<script>
function printInvoice() {
    var printContents = document.getElementById('invoiceContainer').innerHTML;
    var originalContents = document.body.innerHTML;

    var printWindow = window.open('', '', 'height=600,width=800');
    printWindow.document.write('<html><head><title>Invoice Summary</title>');
    printWindow.document.write('<style>');
    printWindow.document.write('body { font-family: Arial, sans-serif; margin: 0; padding: 20px; }');
    printWindow.document.write('.invoice-box { max-width: 800px; margin: auto; border: 1px solid #eee; padding: 30px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.15); font-size: 16px; line-height: 24px; color: #555; }');
    printWindow.document.write('.invoice-box .text-center { text-align: center; margin-bottom: 20px; }');
    printWindow.document.write('.invoice-box .invoice-item { display: flex; justify-content: space-between; margin-bottom: 10px; padding: 5px 0; border-bottom: 1px solid #eee; }');
    printWindow.document.write('.invoice-box .invoice-item:last-child { border-bottom: none; }');
    printWindow.document.write('.invoice-box .total { font-weight: bold; border-top: 2px solid #eee; padding-top: 10px; }');
    printWindow.document.write('p { margin: 0; }');
    printWindow.document.write('.box-content { padding: 10px; }');
    printWindow.document.write('.logo-text { font-size: 18px; font-weight: bold; text-align: left; }');
    printWindow.document.write('.footer-text { font-size: 12px; text-align: center; margin-top: 20px; }');
    printWindow.document.write('</style>');
    printWindow.document.write('</head><body>');
    printWindow.document.write('<div class="invoice-box">');
    printWindow.document.write('<div class="box-content">');
    printWindow.document.write('<div class="logo-text">IMKL Setapak</div>');
    printWindow.document.write('<div class="text-center">');
    printWindow.document.write('<h1>Summary</h1>');
    printWindow.document.write('</div>');
    printWindow.document.write(printContents);
    printWindow.document.write('</div>');
    printWindow.document.write('<div class="footer-text">This is computer generated invoice no signature required.</div>');
    printWindow.document.write('</div></body></html>');
    printWindow.document.close();
    printWindow.print();
}
</script>


</body>
</html>


