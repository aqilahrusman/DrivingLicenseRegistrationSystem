<?php

include 'driveconnect.php'; // Make sure this file contains the connection code above

$sql = "SELECT sch_name, sch_address FROM school";
$result = $conn->query($sql);
?>


<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>University Website Design - Easy Tutorials</title>
<link rel="stylesheet" href="style-home.css">
<link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,600,700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css"> 
</head>
<body>
    <section class="sub-header">
        <nav>
            <a href="index.html"><img src="images/logo2.0 (2).png"></a>
            <div class="nav-links">  
                <ul>
                    <li><a href="index.php">HOME</a></li>
                    <li><a href="about.php">ABOUT</a></li>
                    <li><a href="course.php">SCHOOL</a></li>
                    <li><a href="blog.php">BLOG</a></li>
                    <li><a href="indexnew.php">LOG IN</a></li>
                </ul>
            </div>
        </nav>
            <h1>Our School</h1>
    </section>
    
    
<!---------- course ----------->
    
<section class="course">
        <h1>School We Offer</h1>
        <p>Making sure.</p>
        <div class="row">
            <?php
            if ($result->num_rows > 0) {
                // Output data of each row
                while($row = $result->fetch_assoc()) {
                    echo '<div class="course-col">';
                    echo '<h3>' . $row["sch_name"] . '</h3>';
                    echo '<p>' . $row["sch_address"] . '</p>';
                    echo '</div>';
                }
            } else {
                echo "0 results";
            }
            $conn->close();
            ?>
        </div>
    </section>


<!-------- footer ---------->

<section class="footer">
    <h4>About Us</h4>
    <p>Driving Excellence, Everywhere: Unlock your full potential with our world-class driving classes. With personalized instruction and a focus on safety, <br>we ensure that you become a competent and responsible driver no matter where you are.</p>
    <div class="icons">
        <a href="https://www.facebook.com/imklsetapakofficial/"><i class="fa fa-facebook"></i></a>
        <a href="https://x.com/_DrivingEmpire/status/1677384454049009665"><i class="fa fa-twitter"></i></a>
        <a href="https://www.instagram.com/imklsetapakofficial/"><i class="fa fa-instagram"></i></a>  
    </div>
</section>
 
    
</body>
</html>    