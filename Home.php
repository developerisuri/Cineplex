<?php
include('DB_Operation.php');

?>




<!DOCTYPE html>
<html>
    <head>
       <meta name="viewport" content="width=device-width, initial-scale=1.0">
       <title>Cineplex</title>

       <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
       <link href="CSS/Home.css" rel="stylesheet">
       <link rel="stylesheet" href="/owl.carousel.min.css" />
      </head>

    <body class="bg-dark">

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
                        <a class="nav-link active" aria-current="page" href="AdminLogin.php">Admin</a>
                      </li>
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




        <div>
            <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-indicators">
                  <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                  <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
                  <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
                </div>
                <div class="carousel-inner" >
                  <div class="carousel-item active" >
                    <img src="Images/barbie.jpg" class="d-block w-100" alt="...">
                    <div class="carousel-caption d-none d-md-block">
                      <h5>Barbie Now Showing...</h5>
                      <a href="Booking.php"><button>Book Now</button></a>
                    </div>
                  </div>
                  <div class="carousel-item">
                    <img src="Images/up.jpg" class="d-block w-100" alt="...">
                    <div class="carousel-caption d-none d-md-block">
                      <h5>UPgraded</h5>
                      <p>Girl got a upgrade for a Business Class</p>
                    </div>
                  </div>
                  <div class="carousel-item">
                    <img src="Images/elemental 2.jpg" class="d-block w-100" alt="...">
                    <div class="carousel-caption d-none d-md-block">
                      <h5>Elemental</h5>
                      <p>Amber and Wade with a new Adventure</p>
                    </div>
                  </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
                  <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                  <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
                  <span class="carousel-control-next-icon" aria-hidden="true"></span>
                  <span class="visually-hidden">Next</span>
                </button>
              </div>
        </div>

        <br><br><br><br>
        <div>
          
          <h1><div class="p-3 mb-2 bg-success text-white">NOW SHOWING...</div></span></h>
   </div>

        <div class="gallery-wrap-1">
          <img src="Images/backk.png" id="backBtn">
          <div class="gallery" >
            <div>
              <span><img src="Images/ele.jpg"></span>
              <span><img src="Images/morbius.jpg"></span>
              <span><img src="Images/fifth.jpg"></span>
            </div>
            <div>
              <span><img src="Images/th.jpg"></span>
              <span><img src="Images/sonic.jpeg"></span>
              <span><img src="Images/moanau.jpg"></span>
            </div>
    </div>

          <img src="Images/nextt.png" id="nextBtn">

        </div>
        
        <script>
          let scrollContainer = document.querySelector(".gallery");
           let backBtn = document.getElementById("backBtn");
           let nextBtn = document.getElementById("nextBtn");

           scrollContainer.addEventListener("wheel",(evt)=> {
            evt.preventDefault();
            scrollContainer.scrollLeft+= evt.deltaY;

           });

           nextBtn.addEventListener("click",()=>{
              scrollContainer.style.scrollBehaviour = " smooth";
          scrollContainer.scrollLeft +=900;
        });

             backBtn.addEventListener("click",()=>{
              scrollContainer.style.scrollBehaviour = " smooth";

                       scrollContainer.scrollLeft -=900;
              });
        </script>
        
        <div id="carouselExampleSlidesOnly" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item carousel-image bg-img-1 active">
              <!--img src="Images/moana.jpg" class="d-block w-100" alt="..."-->
            </div>
            <div class="carousel-item carousel-image bg-img-2 " >
              <!--img src="Images/elemental 2.jpg" class="d-block w-100" alt="..."-->
            </div>
            <div class="carousel-item carousel-image bg-img-3">
              <!--img src="Images/morbius.jpg" class="d-block w-100" alt="..."-->
            </div>
          </div>
        </div>

        <br><br><br><br>

        <div>
          
          <h1><div class="p-3 mb-2 bg-primary text-white">UPCOMING....</div></span></h>
   </div>

        <div class="gallery-wrap-2">
          <img src="Images/backk.png" id="backBtn2">
          <div class="gallery2" >
            <div>
              <span><img src="Images/Garfield.jpg"></span>
              <span><img src="Images/Lift.jpg"></span>
              <span><img src="Images/up.jpg"></span>
            </div>

            <div>
              <span><img src="Images/ooo.jpg"></span>
              <span><img src="Images/thor.jpg"></span>
              <span><img src="Images/pe.jpg"></span>
            </div>
    </div>

          <img src="Images/nextt.png" id="nextBtn2">

        </div>

        <script>
          let scrollContainer2 = document.querySelector(".gallery2");
           let backBtn2 = document.getElementById("backBtn2");
           let nextBtn2= document.getElementById("nextBtn2");

           scrollContainer2.addEventListener("wheel",(evt)=> {
            evt.preventDefault();
            scrollContainer2.scrollLeft+= evt.deltaY;

           });

           nextBtn2.addEventListener("click",()=>{
              scrollContainer2.style.scrollBehaviour = " smooth";
          scrollContainer2.scrollLeft +=900;
        });

             backBtn2.addEventListener("click",()=>{
              scrollContainer2.style.scrollBehaviour = " smooth";

                       scrollContainer2.scrollLeft -=900;
              });
        </script>
      
  
       <table>
        <div class="info">

          <tr><tr>
            <td><h6><a href="Home.css">Home<a><h4></td>
          <td><h6><a href="SignIn.css">SignIn<a><h4></td>
          </tr></tr>
          <tr> <tr><td><h6><a href="Login.css">Login<a><h4></td>
          <td><h6><a href="Booking.css">Booking<a><h4></td>
            </tr></tr>
          <tr>
            <td><h6><a href="ShowDetails.css">ShowDetails<a><h4></td>
         <td> <h6><a href="Parking.html">Parking<a><h4></td>
         <td>  <h6><a href="Theater.html">Theater<a><h4></td></tr>
         <tr> <td> <h6><a href="AboutUs.html">About Us<a><h4></td>
          <td><h6><a href="Contact.php">Contact Us<a><h4></td>
          <td><h6><a href="Feedback.php">Feedback<a><h4></td>
            </tr>
            </div>

            <footer>
    &copy;2024 Cineplex Movies Kandy
</footer>

       </table>

      
      
          <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
  
    </body>
    
</html>