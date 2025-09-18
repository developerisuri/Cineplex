<!DOCTYPE html>
<html>

    <head>
       <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <link href="CSS/SignIn.css" rel="stylesheet">

    </head>

    <body>

        <div>
            <nav class="navbar navbar-expand-lg  navbar-dark ">
                <div class="container">
                  <a class="navbar-brand" href="#">   
                <img class="logo" src="Images/cine.jpg">
                Cineplex
                 </a>
                
                
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                  </button>
                  <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                      <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="Home.html">Home</a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="SignIn.php">Sign In</a>
                      </li>
                      <li class="nav-item " >
                        <a class="nav-link" href="Booking.php">Ticket Booking</a>
                      </li>
                      <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                          Menu
                        </a>
                        <ul class="dropdown-menu">
                          <li><a class="dropdown-item" href="ShowDetails.php">Show Times</a></li>
                          <li><a class="dropdown-item" href="Theater.html">Theater</a></li>
                          <li><a class="dropdown-item" href="Ticket.php">Seating</a></li>

                          <li><hr class="dropdown-divider"></li>
                          <li><a class="dropdown-item" href="Parking.html">Parking Facilities</a></li>
                          <li><a class="dropdown-item" href="AboutUs.html">About Us</a></li>
                          <li><a class="dropdown-item" href="Contact.php">Contact Us</a></li>
                          <li><a class="dropdown-item" href="Feedback.php">Feedback</a></li>
                          <li><a class="dropdown-item" href="Search.php">Search Movies</a></li>

                        </ul>
                      </li>  
                    </ul>
                    <form class="d-flex" role="search">
                      <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
                      <button class="btn btn-outline-success" type="submit">Search</button>
                    </form>
                  </div>
                </div>
              </nav>
        </div>

        <br><br>
         <div class = "signup-box">
          <?php
          if(isset($_POST["submit"])){
            $fullname = $_POST["fullname"];
            $email= $_POST["email"];
            $password = $_POST["password"];
            $passwordRepeat = $_POST["repeat_password"];

            $passwordHash = password_hash($password,PASSWORD_DEFAULT);

            $errors = array();

            if(empty($fullname) OR empty($email) OR empty($password) OR empty($passwordRepeat)){
              array_push($errors,"All fields are required");

            }
            
          
           if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
            array_push($errors,"Email is not valid");

           }
          
           
           if (strlen($password)<8){
            array_push($errors,"Password must be at least 8 characters long");

           }

           if ($password!==$passwordRepeat){
            array_push($errors,"Password does not match");

           }
           require_once"DB_Operation.php";
           $sql= "SELECT * FROM users WHERE email = '$email'";
           $result = mysqli_query($conn,$sql);
           $rowCount =mysqli_num_rows($result);
           if($rowCount>0){
            array_push($errors,"Email already exists!");
           }
           if(count($errors)>0){
            foreach($errors as $error){
              echo "<div class= 'alert alert-danger'>$error</div>";
            }
           }else{
            
            $sql="INSERT INTO users(full_name,email,password) VALUES (?,?,?)";
            $stmt= mysqli_stmt_init($conn);
            $prepareStmt=mysqli_stmt_prepare($stmt,$sql);
            if($prepareStmt){
              mysqli_stmt_bind_param($stmt,"sss",$fullname,$email,$passwordHash);
              mysqli_stmt_execute($stmt);
              echo"<div class='alert alert-success'>You are Registered Successfully</div>";
            }else{
              die("Something went wrong");

            }
           }
           
            
          }
          
          ?>
            <h1>Sign In</h1>
            <h4>It's free and only takes a minute</h4>
            <form action="SignIn.php" method="post">
              <div class="form group">
                <label>Full Name</label>
                <input type="text" class="form-control" name="fullname" placeholder="Full Name">
                <div class="form group">
                <label>Email</label>
                <input type="email" class="form-control" name="email"placeholder="Email">
                <div class="form group">
                <label>Password</label>
                <input type="password"  class="form-control" name="password" placeholder="Password">
                
                <label>Confirm Password</label>
                
                <input type="password"  class="form-control" name="repeat_password"placeholder="Repeat Password">
                <div class="form btn">
                <input type="submit" class="btn btn-primary "value="SignIn" name="submit">

            </form>
        </div>
            <p>By Clicking the Sign Up button,you agree to our <br>
             <a href="#">Terms and Conditions</a> and <a href="#">Policy and Privacy</a>   
            </p>
         </div>
         <p class="para-2">Already have an account ? <a href="Login.php" >Login</a></p>

         <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>


         <footer>
    &copy;2024 Cineplex Movies Kandy
</footer>
    </body>
</html>