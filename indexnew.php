<!DOCTYPE html>
<html>
<head>
    <title>LOGIN</title>
    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,600,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="style.css">
    <link rel="stylesheet" href="style-home.css">

    <style>
        body {
            min-height: 100vh;
            width: 100%;
            background-position: center;
            background-size: cover;
            position: relative;
            overflow: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            font-family: 'Poppins', sans-serif;
        }

        form {
            border: 2px solid #ccc;
            padding: 50px;
            background: #fff;
            border-radius: 15px;
            margin: auto;
            max-width: 30%;
        }

        h2 {
            text-align: center;
            margin-bottom: 40px;
        }

        input {
            display: block;
            border: 2px solid #ccc;
            width: 95%;
            padding: 10px;
            margin: 10px auto;
            border-radius: 5px;
        }

        label {
            color: #888;
            font-size: 18px;
            padding: 10px;
        }

        button {
            float: right;
            background: #555;
            padding: 10px 15px;
            color: #fff;
            border-radius: 5px;
            margin-right: 10px;
            border: none;
        }

        button:hover {
            opacity: .7;
        }

        .error {
            background: #F2DEDE;
            color: #A94442;
            padding: 10px;
            width: 95%;
            border-radius: 5px;
            margin: 20px auto;
        }

        .success {
            background: #D4EDDA;
            color: #40754C;
            padding: 10px;
            width: 95%;
            border-radius: 5px;
            margin: 20px auto;
        }

        h1 {
            text-align: center;
            color: #fff;
        }

        .ca {
            font-size: 14px;
            display: inline-block;
            padding: 10px;
            text-decoration: none;
            color: #444;
        }

        .ca:hover {
            text-decoration: underline;
        }

        .contact-us {
            display: block;
            text-align: center;
            margin-top: 20px;
            font-size: 17px;
            color: DodgerBlue; /* Change link color */
        }

        .contact-us:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <section class="header">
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

        <form action="loginnew.php" method="post">
            <h2>Login to IMKL Setapak</h2>
            <?php if (isset($_GET['error'])) { ?>
                <p class="error"><?php echo $_GET['error']; ?></p>
            <?php } ?>
            <label>Email</label>
            <input type="text" name="email" placeholder="Email"><br>

            <label>Password</label>
            <input type="password" name="password" placeholder="Password"><br>

            <button type="submit">Login</button>

            <a href="signup.php" class="ca">Create an account</a>
        </form>

       
    </section>
</body>
</html>
