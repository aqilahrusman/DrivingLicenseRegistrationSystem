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
    <section class="header">
        
        <nav>
            <a href="index.html"><img src="images/logo2.0 (2).png"></a> <!--<img src="images/logoo.png">-->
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
        
        <div class="text-box">
            <h1>IMKL SETAPAK <br> DRIVING INSTITUTION</h1>
            <p>Start learning to drive today. We have more positive reviews than anyone else. <br>We make learning to drive easy and stress free</p>
            <a href="loginnew.php" class="hero-btn">Register</a>
        </div>
    </section>
   
</body>
</html>







