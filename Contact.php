<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width-device-width,initial-scale-1.0">
        <title>Contact Us</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

        <link href="CSS/Contact.css" rel="stylesheet">
    

    </head>
    
     
    <body>
    <?php
      $msg="";
      $id="";
      $fullname="";
      $email="";
      $subject="";
      $message="";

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
            $id = $_POST["ID"];
            $fullname = $_POST["fullname"];
            $email= $_POST["Email"];
            $subject = $_POST["Subject"];
            $message = $_POST["Message"];

          

            $errors = array();

            if(empty($fullname) OR empty($email) OR empty($subject) OR empty($message)){
              array_push($errors,"All fields are required");

            }
            
          
           if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
            array_push($errors,"Email is not valid");

           }
          
        
           }else{
            require_once"DB_Operation.php";
           
          $sql = "INSERT INTO contact VALUES ('$id','$fullname','$email','$subject' , '$message')";
                    if(mysqli_query($conn,$sql)){
                    $msg =" Record Inserted";
                           }else{
            $msg=mysqli_error($conn);
                       }

                            }
            
          
          
          ?>
          
        <h1>Contact Us</h1>
        <p>Feel free to Contact Us and We will get back to you as soon as possible</p>
        <form action="Contact.php" method="post">

        <label for="id">ID</label>
            <input type="text" name="id" placeholder="ID">

            <label for="fullname">Name</label>
            <input type="text" name="fullname" placeholder="Name">

            <label for="email">Email</label>
            <input type="email" name="email" placeholder="Email">

            <label for="subject">Subject</label>
            <input type="text" name="subject" placeholder="Subject">


            <label for="message">Message</label>
           <textarea name="message" placeholder="Message" cols="30" rows="10"></textarea>

           <input type="submit" value="Send">

        </form>
     </div>
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>


    </body>
</html>