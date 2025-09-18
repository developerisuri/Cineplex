<?php
/*
session_start();
if(!isset($_SESSION["users"])){
  header("Location:Login.php");
}
*/
?>

<!DOCTYPE html>
<html lang="en">
    <head>
      <meta charset="UTF-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      
      
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

      <link href="CSS/Ticket.css" rel="stylesheet">
      <title>Ticket Booking</title>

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
                  <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="Login.php">Login</a>
                  </li>
                  <li class="nav-item " >
                    <a class="nav-link" href="Booking.php"> Booking</a>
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
                      <li><a class="dropdown-item" href="Search.php">Search Movie</a></li>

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
<br>
<div class="movie-container">
  <label>Select a Movie: </label>
  <select  id="movie">
    <option value="220">Barbie </option>
    <option value="320">Elemental</option>
    <option value="250">Morbius</option>
    <option value="260">The Fifth Element</option>
  </select>
</div>
  
    <ul class="showcase">
      <li>
        <div class="seat"> </div>
        <small>Available</small>
      </li>
    
      <li>
        <div class="seat selected"></div>
        <small>Selected</small>

        
      </li>

      <li>
        <div class="seat sold"></div>
          <small>Sold</small>
  
          
      </li>
    </ul>

   <div class="container">
    <div class="screen"></div>

    <div class="row">
        <div class="seat selected"></div>
        <div class="seat"></div>
        <div class="seat"></div>
        <div class="seat sold"></div>
        <div class="seat sold"></div>
        <div class="seat"></div>
        <div class="seat selected"></div>
        <div class="seat"></div>

      </div>

      <div class="row">
        <div class="seat"></div>
        <div class="seat"></div>
        <div class="seat"></div>
        <div class="seat "></div>
        <div class="seat selected "></div>
        <div class="seat selected"></div>
        <div class="seat sold"></div>
        <div class="seat sold"></div>

      </div>

      <div class="row">
        <div class="seat sold"></div>
        <div class="seat sold"></div>
        <div class="seat"></div>
        <div class="seat selected "></div>
        <div class="seat selected "></div>
        <div class="seat"></div>
        <div class="seat"></div>
        <div class="seat"></div>

      </div>

      <div class="row">
        <div class="seat selected"></div>
        <div class="seat selected"></div>
        <div class="seat"></div>
        <div class="seat sold"></div>
        <div class="seat sold"></div>
        <div class="seat"></div>
        <div class="seat"></div>
        <div class="seat"></div>

      </div>
      <div class="row">
        <div class="seat"></div>
        <div class="seat"></div>
        <div class="seat sold"></div>
        <div class="seat sold"></div>
        <div class="seat "></div>
        <div class="seat selected"></div>
        <div class="seat selected"></div>
        <div class="seat"></div>

      </div>
   </div>

  <p class="text">
    You have selected <span id="count"> 0 </span>seat for a price of LKR.<span id="total"> 0 </span>
  </p>



  <script>
    
    console.log();
       
  </script>

      <script src="js/Ticket.js"> </script>
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>

<a href="Home.php" class="btn btn-warning">Logout</a>
<br><br><br>
<a href="Booking.php" class="btn btn-warning">Book</a>


    </body>
</html>