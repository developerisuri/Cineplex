

<!DOCTYPE html>

<html lang="en">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

    <link href="CSS/Login.css" rel="stylesheet">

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
                    <a class="nav-link active" aria-current="page" href="Home.php">Home</a>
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
                      <li><a class="dropdown-item" href="Ticket.html">Seating</a></li>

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
    <div class="login-box">
      <?php
if(isset($_POST["login"])){
  $email = $_POST["email"];
  $password = $_POST["password"];
  require_once "DB_Operation.php";
  $sql="SELECT * FROM users WHERE email = '$email'";
  $result = mysqli_query($conn,$sql);
  $user = mysqli_fetch_array($result,MYSQLI_ASSOC);
  if($user){
     if(password_verify($password,$user["password"])){
    
      session_start();
      $_SESSION["users"] ="yes";
      header("Location:Booking.php");
      die();
     }else{
    echo "<div class='alert  alert-danger'>Password does not match</div>";

     }

  }else{
    echo "<div class='alert  alert-danger'>Email does not exsist</div>";
  }
}
      ?>
        <h1>Login</h1>
        <form action="Login.php" method="post">
          <div class="input-box">
            <label>Email</label>
            <i class='bx bxs-envelope'></i>
            <input type="email" placeholder="Enter Email" name="email" class="form-control" required>
          </div>
            
          <div class="input-box">
            <label>Password</label>
            <i class='bx bxs-lock'></i>
            <input type="password" placeholder="Enter Password" name="password" class="form-control" required>
          </div>
            
            <div class="remember-forgot">
              <label><input type="checkbox">Remember Me</label>
            <a href="#">Forgot Password?</a>
             
            </div>
           <div class="form-btn">
            <input type="submit" value="Login" name="login" class="btn btn-primary">
         

        </form>
    </div>
    <p class="para-2">
        Do not have an Account?<a href="SignIn.php">Sign Up Here</a>
    </p>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <script src="https://unpkg.com/boxicons@2.1.4/dist/boxicons.js"></script>
</body>

</html>