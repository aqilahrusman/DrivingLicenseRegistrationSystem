<?php

include 'driveconnect.php'; // Ensure this file contains the database connection script


$sql = "SELECT class_name, class_price FROM class";
$result = $conn->query($sql);

$licenseCategoriesHtml = '';

if ($result->num_rows > 0) {
    $licenseCategoriesHtml .= '<div class="blog-right">';
    $licenseCategoriesHtml .= '<h3>License Categories</h3>';
    while($row = $result->fetch_assoc()) {
        $licenseCategoriesHtml .= '<div>';
        $licenseCategoriesHtml .= '<span>' . htmlspecialchars($row["class_name"]) . '</span>';
        $licenseCategoriesHtml .= '<span>RM' . htmlspecialchars($row["class_price"]) . '</span>';
        $licenseCategoriesHtml .= '</div>';
    }
    $licenseCategoriesHtml .= '</div>';
} else {
    $licenseCategoriesHtml .= "0 results";
}

$conn->close();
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
            <h1>BEST DRIVING ACADEMY, IMKL SETAPAK.</h1>
    </section>
    
<!---------- Blog Page Content ---------->
    
    <section class="blog-content">

        <div class="row">
        <div class="blog-left">
            <img src="images/blog.jpg">
                <h2>BEST DRIVING ACADEMY! IMKL SETAPAK!</h2>
        
            <p>Established in 1998, IMKL Setapak was licensed and awarded as the BEST DRIVING ACADEMY & 5 STAR Rated Driving Academy by the Road Transport Department of Malaysia. Comprehensively equipped with professionally built driving and riding circuit facilities, our main campuses are located in Kampung Melayu Subang (near Subang Airport) and Bandar Bukit Puchong 2. </p>
            <br>
            <p>We are committed in providing the Professional Training & Best Driver’s Education services for our Local and International Candidates, with strong focus on Safe Driving and observing road rules and laws at all times and in under any circumstances.</p>
            <br>
            <p>Our vision is to be the leading driving academy in Malaysia</p>
            <br>
            <p>Our mission is to provide professional training for every driver with strong focus on safe driving and observing road rules and laws at all times and in under any circumstances</p>
        </div>  
        

       <?php echo $licenseCategoriesHtml; ?>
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