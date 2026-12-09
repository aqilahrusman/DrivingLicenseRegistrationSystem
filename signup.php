
<!DOCTYPE html>
<html>
<head>
	<title>SIGN UP</title>
     <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,600,700&display=swap" rel="stylesheet">
	<link rel="stylesheet" type="text/css" >

     <style>
body {
     min-height: 100vh;
     width: 100%;
     background-image: linear-gradient(rgba(4,9,30,0.7),rgba(4,9,30,0.7)),url(images/banner.jpg);
     background-position: center;
     background-size: cover;
     position: relative;
     overflow: hidden;
     display: flex;
     justify-content: center;
     align-items: center;
     height: 100vh;
     flex-direction: column;

}

*{
     font-family: 'Poppins', sans-serif;
     box-sizing: border-box;
}

form {
     width: 500px;
     border: 2px solid #ccc;
     padding: 10px;
     background: #fff;
     border-radius: 15px;
}

h2 {
     text-align: center;
     margin-bottom: 40px;
}

input {
     display: block;
     border: 2px solid #ccc;
     width: 97%;
     padding: 10px;
     margin: 10px auto;
     border-radius: 5px;
}
label {
     color: #888;
     font-size: 15px;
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
button:hover{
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
     font-size: 15px;
     display: inline-block;
     padding: 10px;
     text-decoration: none;
     color: #444;
}
.ca:hover {
     text-decoration: underline;
} 
</style>
</head>
<body>
     <!--begin::Logo-->
          
     <!--end::Logo-->
     <form action="signup-check.php" method="post">
     	<h2>SIGN UP</h2>
     	<?php if (isset($_GET['error'])) { ?>
     		<p class="error"><?php echo $_GET['error']; ?></p>
     	<?php } ?>

          <?php if (isset($_GET['success'])) { ?>
               <p class="success"><?php echo $_GET['success']; ?></p>
          <?php } ?>

          <label>First Name</label>
          <?php if (isset($_GET['fname'])) { ?>
               <input type="text" 
                      name="fname" 
                      placeholder="First Name"
                      value="<?php echo $_GET['fname']; ?>"><br>
          <?php }else{ ?>
               <input type="text" 
                      name="fname" 
                      placeholder="First Name"><br>
          <?php }?>

          <label>Last Name</label>
          <?php if (isset($_GET['lname'])) { ?>
               <input type="text" 
                      name="lname" 
                      placeholder="Last Name"
                      value="<?php echo $_GET['lname']; ?>"><br>
          <?php }else{ ?>
               <input type="text" 
                      name="lname" 
                      placeholder="Last Name"><br>
          <?php }?>

          <label>Email</label>
          <?php if (isset($_GET['email'])) { ?>
               <input type="Email" 
                      name="email" 
                      placeholder="Email"
                      value="<?php echo $_GET['email']; ?>"><br>
          <?php }else{ ?>
               <input type="Email" 
                      name="email" 
                      placeholder="Email"><br>
          <?php }?>


     	<label>Password</label>
     	<input type="password" 
                 name="password" 
                 placeholder="Password"><br>

          <label>Confirm Password</label>
          <input type="password" 
                 name="re_password" 
                 placeholder="Confirm Password"><br>

     	<button type="submit">Sign Up</button>
          <a href="indexnew.php" class="ca">Already have an account?</a>
     </form>
</body>
</html>
