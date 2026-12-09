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
    <link rel="stylesheet" href="regstyle.css">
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
            <a href= "regindex.php" class = "active">
                <i class="bx bx-home"></i>
                <span class="nav-item">Class Registration</span>
            </a>
            <span class="tooltip">Class Registration</span>
        </li>
        <li>
            <a href= "prsnlinfo.php">
                <i class="bx bx-body"></i>
                <span  class="nav-item">Personal Info</span>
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
            <span class="tooltip">Status</span>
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
</div>
    

    <div class="main-content">


<div class="form-wizard">
    <div class="steps-header">
        <div id="step-1-header"><b>Class</b></div>
        <div id="step-2-header"><b>School</b></div>
        <div id="step-3-header"><b>Document</b></div>
        <div id="step-4-header"><b>Payment</b></div>
        <div id="step-4-header"><b>Completed</b></div>
    </div>

    <form id="multistep-form" action="reg-check.php" method="POST" enctype="multipart/form-data">
    <div class="form-step active" id="step-1">
        <div class="form-group">
            <label for="class">Choose a class:</label>
            <select id="class" name="chosen-class-id" onchange="autoFill()">
                <option value="">Select...</option>
                <?php
                if ($result_classes->num_rows > 0) {
                    while ($row = $result_classes->fetch_assoc()) {
                        $class_id = $row['class_id'];
                        $class_package = $row['class_package'];
                        $class_name = $row['class_name'];
                        $class_price = $row['class_price'];
                        ?>
                        <option value="<?php echo $class_id; ?>">
                            <?php echo htmlspecialchars($class_package) . ' : ' . htmlspecialchars($class_name). ' : ' . $class_price; ?>
                        </option>
                        <?php
                    }
                } else {
                    echo "No classes found";
                }
                ?>
            </select>
        </div>
        <div class="form-group"> 
            <label for="license">Package:</label>
            <input type="text" id="license" readonly>
        </div>
        <div class="form-group">
            <label for="description">Description:</label>
            <input type="text" id="description" readonly>
        </div>
        <div class="form-group">
            <label for="price">Price:</label>
            <input type="text" id="price" readonly>
        </div>
    </div>
    
    <div class="form-step" id="step-2">
        <div class="school-card-container" id="school-container">
            <?php
            if ($result_schools->num_rows > 0) {
                while($row = $result_schools->fetch_assoc()) {
                    $sch_id = $row['sch_id'];
                    $sch_name = $row['sch_name'];
                    $sch_address = $row['sch_address'];
                    $sch_pnumber = $row['sch_pnumber'];
                    ?>
                    <div class="school-card" onclick="selectSchool(this, '<?php echo $sch_id; ?>', '<?php echo $sch_name; ?>', '<?php echo $sch_address; ?>', '<?php echo $sch_pnumber; ?>')">
                        <h3><?php echo $sch_name; ?></h3>
                        <p>Address: <?php echo $sch_address; ?></p>
                        <p>Phone: <?php echo $sch_pnumber; ?></p>
                    </div>
                    <?php
                }
            } else {
                echo "No schools found";
            }
            ?>
        </div>
        <input type="hidden" id="selected-school" name="chosen-school-id" value="">
    </div>
    
    <div class="form-step" id="step-3">
        <div class="form-group">
            <label for="document">Upload IC:</label>
            <div class="upload-container" id="upload-container">
                <input type="file" id="document" name="document" accept="image/*,application/pdf" onchange="previewFile()" hidden>
                <label for="document" class="upload-label">Drag & Drop your file here or click to select</label>
                <div id="file-preview"></div>
            </div>
            <p class="reminder">Please upload a clear image or PDF of your identification card.</p>
        </div>
    </div>
    
    <div class="form-step" id="step-4">
        <div class="form-group">
            <label for="card-name">Name on Card<span class="required">*</span>:</label>
            <input type="text" id="card-name" required>
        </div>
        <div class="form-group">
            <label for="card-number">Card Number<span class="required">*</span>:</label>
            <input type="text" id="card-number" required>
        </div>
        <div class="form-group">
            <label>Expiration Date<span class="required">*</span>:</label>
            <div class="expiration-date-ccv">
                <div class="expiration-date">
                    <select id="exp-month" required>
                        <option value="">Month</option>
                        <option value="01">01</option>
                        <option value="02">02</option>
                        <option value="03">03</option>
                        <option value="04">04</option>
                        <option value="05">05</option>
                        <option value="06">06</option>
                        <option value="07">07</option>
                        <option value="08">08</option>
                        <option value="09">09</option>
                        <option value="10">10</option>
                        <option value="11">11</option>
                        <option value="12">12</option>
                    </select>
                    <select id="exp-year" required>
                        <option value="">Year</option>
                        <option value="2023">2023</option>
                        <option value="2024">2024</option>
                        <option value="2025">2025</option>
                        <option value="2026">2026</option>
                        <option value="2027">2027</option>
                        <option value="2028">2028</option>
                        <option value="2029">2029</option>
                        <option value="2030">2030</option>
                    </select>
                </div>
                <div class="ccv-container">
                    <label for="ccv">CCV<span class="required">*</span>:</label>
                    <input type="text" id="ccv" placeholder="CCV" required>
                </div>
            </div>
        </div>
    </div>

    <div class="form-step" id="step-5">
        <div class="invoice">
            <div class="invoice-header">
                <h3>Invoice</h3>
                <p>Thank you for your submission!</p>
            </div>
            <div class="invoice-body">
                <p><strong>Chosen Class:</strong> <span id="chosen-class"></span></p>
                <p><strong>Chosen School:</strong> <span id="chosen-school"></span></p>
                <p><strong>Payment Status:</strong> Waiting for approval (2-3 business days)</p>
            </div>
        </div>
    </div>
    
    
    <div class="step-buttons">
        <button id="prevBtn" onclick="nextPrev(-1)" disabled>Previous</button>
        <button id="nextBtn" onclick="nextPrev(1)">Next</button>
    </div>   
    </form> 
</div>

<script>
    let btn = document.querySelector('#btn')
    let sidebar = document.querySelector('.sidebar')

    btn.onclick = function () {
        sidebar.classList.toggle('active');
    };
    </script>

<script src="regscript.js"></script>
</body>
</html>


