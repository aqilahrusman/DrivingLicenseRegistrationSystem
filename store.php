<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pricing Table</title>
    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,600,700&display=swap" rel="stylesheet">
     <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet"> <!-- url for icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css"/>
    <link rel="stylesheet" href="pstyle.css">
</head>
<body>

           <div class="sidebar">

    <div class="top">
        <div class="logo"> 
            <!--<i class="bx bx-car"></i> -->
            <span>IMKL SETAPAK</span>
        </div>
        <i class="bx bx-menu" id="btn"></i>
    </div>
   <div class="user">
        <img src= "image/img.jpg" alt="me" class="img">
         <div>
            <p class="bold"><?php echo $stud_fname; ?></p>
            <p class="bold"><?php echo $stud_lname; ?></p>
            <p>Student</p>
        </div> 
    </div> 
    <ul>
        <li>
            <a href= "newss.html" class="active">
                <i class="bx bx-home"></i>
                <span class="nav-item">Main Page</span>
                </a>
            <span class="tooltip">Main Page</span>
        </li>
         <li>
            <a href="CSSexampletest.html">
                <i class="bx bxs-food-menu"></i>
                <span class="nav-item">Class Registration</span>
            </a>
            <span class="tooltip">Class Registration</span>
        </li>
        <li>
            <a href= "blog.html">
                <i class="bx bx-body"></i>
                <span class="nav-item">Personal Info</span>
            </a>
            <span class="tooltip">Personal Info</span>
        </li>
        <li>
            <a href="CSSexampletest.html">
                <i class="bx bxs-food-menu"></i>
                <span class="nav-item">E-book</span>
            </a>
            <span class="tooltip">E-book</span>
        </li>
          <li>
            <a href="cuba.html">
                <i class="bx bx-revision"></i>
                <span class="nav-item">Request Status</span>
            </a>
            <span class="tooltip">Request Status</span>
        </li>
        <li>
            <a href="cuba.html">
                <i class="bx bxs-log-out"></i>
                <span class="nav-item">Log Out</span>
            </a>
            <span class="tooltip">Log Out</span>
        </li>

    </ul>
</div>

    <div class="main-content">

    <div class="pricing-table">
        <div class="row">
            <div class="table">
                <h2>Automatic Car (DA)</h2>
                <h1>RM2500</h1>
                <span>Before 8% SST</span>
                <ul>
                    <li><i class="fa-solid fa-square-check"></i> Unlimited JPJ Re-Test</li>
                    <li><i class="fa-solid fa-square-check"></i> FREE Transport</li>
                    <li><i class="fa-solid fa-square-check"></i> FREE Food & Drinks</li>
                    <li><i class="fa-solid fa-square-check"></i> FREE 3 Attempts For Computer Theory Test</li>
                    <li><i class="fa-solid fa-square-check"></i> Non MYKAD Holders Price - RM2600</li>
                </ul>
                <a href="#">Choose Plan</a>
            </div>

            <div class="table">
                <h2>Manual Car (D)</h2>
                <h1>RM1834</h1>
                <span>Before 8% SST</span>
                <ul>
                    <li><i class="fa-solid fa-square-check"></i> Unlimited JPJ Re-Test</li>
                    <li><i class="fa-solid fa-square-check"></i> FREE Transport</li>
                    <li><i class="fa-solid fa-square-check"></i> FREE Food & Drinks</li>
                    <li><i class="fa-solid fa-square-check"></i> FREE 3 Attempts For Computer Theory Test</li>
                    <li><i class="fa-solid fa-square-check"></i> Qualified Age is 18 Years Old</li>

                </ul>
                <a href="#">Choose Plan</a>
            </div>

            <div class="table">
                <h2>Lorry (E)</h2> 
                <h1>RM1378</h1>
                <span>Before 8% SST</span>
                <ul>
                    <li><i class="fa-solid fa-square-check"></i> Unlimited JPJ Re-Test</li>
                    <li><i class="fa-solid fa-square-check"></i> FREE Transport</li>
                    <li><i class="fa-solid fa-square-check"></i> FREE Food & Drinks</li>
                    <li><i class="fa-solid fa-square-check"></i> FREE 2 Attempts For Computer Theory Test</li>
                    <li><i class="fa-solid fa-square-check"></i> Qualified Age is at least 21 years old</li>
                </ul>
                <a href="#">Choose Plan</a>
            </div>
        </div>

        <div class="row">
            <div class="table">
                <h2>Tractor (H)</h2>
                <h1>RM985</h1>
                <span>Before 8% SST</span>
                <!--<p>For most businesses that want to optimize their web queries.</p>-->
                <ul>
                    <li><i class="fa-solid fa-square-check"></i> Unlimited JPJ Re-Test</li>
                    <li><i class="fa-solid fa-square-check"></i> FREE Transport</li>
                    <li><i class="fa-solid fa-square-check"></i> FREE Food & Drinks</li>
                    <li><i class="fa-solid fa-square-check"></i> FREE 2 Attempts For Computer Theory Test</li>
                    <li><i class="fa-solid fa-square-check"></i> Qualified Age is at least 21 years old</li>
                </ul>
                <a href="#">Choose Plan</a>
            </div>

            <div class="table">
                <h2>Motorcycle (B2)</h2>
                <h1>RM700</h1>
                <span>Before 8% SST<span>
                <ul>
                    <li><i class="fa-solid fa-square-check"></i> Unlimited JPJ Re-Test</li>
                    <li><i class="fa-solid fa-square-check"></i> FREE Transport</li>
                    <li><i class="fa-solid fa-square-check"></i> FREE Helmet & Vest</li>
                    <li><i class="fa-solid fa-square-check"></i> FREE Food & Drinks</li>
                    <li><i class="fa-solid fa-square-check"></i> Non MYKAD Holders Price- RM800*</li>
                </ul>
                <a href="#">Choose Plan</a>
            </div>

            <div class="table">
                <h2>Superbike (B-FULL)</h2>
                <h1>RM1300</h1>
                <span>Before 8% SST</span>
                <!--<p>For most businesses that want to optimize their web queries.</p>-->
                <ul>
                    <li><i class="fa-solid fa-square-check"></i> Unlimited JPJ Re-Test</li>
                    <li><i class="fa-solid fa-square-check"></i> FREE Transport</li>
                    <li><i class="fa-solid fa-square-check"></i> FREE Food & Drinks</li>
                    <li><i class="fa-solid fa-square-check"></i> FREE Helmet & Vest</li>
                    <li><i class="fa-solid fa-square-check"></i> Non MYKAD Holders Price-RM1100*</li>
                </ul>
                <a href="#">Choose Plan</a>
            </div>
        </div>
    </div>
    

   <script>
    let btn = document.querySelector('#btn')
    let sidebar = document.querySelector('.sidebar')

    btn.onclick = function () {
        sidebar.classList.toggle('active');
    };
   </script>

</body>
</html>
