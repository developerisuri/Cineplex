<DOCTYPE html>
    <html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <link href="CSS/Feedback.css" rel="stylesheet">





</head>
<body>
<?php
      $msg="";
      $email="";
      $feedback="";
      

      ?>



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
                      <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="Login.php">Login</a>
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


<div class="container">
<?php

if(isset($_POST["submit"])){
    $email=$_POST['email'];
    $feedback=$_POST['feedback'];


    $errors = array();
    if(empty(empty($email) OR empty($feedback))){
        array_push($errors,"All fields are required");

    }else{

    include "DB_Operation.php";
    $sql = "INSERT INTO feedback VALUES ('$email','$feedback')";
    if(mysqli_query($conn,$sql)){
    $msg =" Record Inserted";
           }else{
   $msg=mysqli_error($conn);
       }

            }


}

?>


    <h1>Please Enter your Email and Feedback</h1>
    <form action="Feedback.php" method="post">
<div class="mb-3">
  <label for="email" class="form-label">Email address</label>
  <input type="email" name="email" class="form-control" id="email" placeholder="name@example.com">
</div>
<div class="mb-3">
  <label for="feedback" class="form-label">Enter Your Feedback</label>
  <textarea class="form-control" name="feedback" id="feedback" rows="3"></textarea>
</div>
<button type="submit" class="btn btn-primary" placeholder="submit">Send</button>
</form>

</div>
</body>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>

    </html>