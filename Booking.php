
<!DOCTYPE html>
<html>
    <head>
       <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>Booking
        </title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <link href="CSS/Booking.css" rel="stylesheet">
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
                        <a class="nav-link" href="#">Ticket Booking</a>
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
    <div class="Booking">
        <h1>Movie Ticket Booking</h1>
            
            <form action="Booking.php" method="post">

            <?php
          if(isset($_POST["submit"])){
            $fullname = $_POST["fullname"];
            $email= $_POST["email"];
            $movie = $_POST["movie"];
            $seat = $_POST["seat"];

            $time = $_POST["time"];
            $date = date('Y-m-d',strtotime($_POST['date']));

            require_once"DB_Operation.php";
            $sql="INSERT INTO booking (full_name,email,movie,seat,time,date) VALUES (?,?,?,?,?,?)";
            $stmt= mysqli_stmt_init($conn);
            $prepareStmt=mysqli_stmt_prepare($stmt,$sql);
            if($prepareStmt){
                mysqli_stmt_bind_param($stmt,"ssssss",$fullname,$email,$movie,$seat,$time,$date);
                mysqli_stmt_execute($stmt);
                echo"<div class='alert alert-success'> Booked Successfully</div>";
              }else{
                die("Something went wrong");
  
              }
             }
             
              
            
          
          ?>

              <div class="form group">
                <label>Full Name</label>
                <input type="text" class="form-control" name="fullname" placeholder="Full Name">
                <br><br>
                <div class="form group">
                <label>Email</label>
                <input type="email" class="form-control" name="email"placeholder="Email">
                <br><br>

                <div>
                <label>Select a Movie: </label>
                <input type="text" class="form-control" name="movies" placeholder="movie">
                  <select name="movie">
                             <option value="Barbie">Barbie </option>
                            <option value="Elemental">Elemental</option>
                              <option value="Morbius">Morbius</option>
                              <option value="The Fifth Element">The Fifth Element</option>
  
                   </select>
</div>
<br><br>
                <div class="form group">
                <label>No.of Seats</label>
                <input type="text" class="form-control" name="seat"placeholder="Seat">
<br><br>
<div>
                   <label>Select a Time: </label>
                <input type="text" class="form-control" name="time" placeholder="time">

                  <select  name="time">
                  <option value="08:30:00 a.m">8.30 a.m. </option>
                   <option value="12:30:00 p.m">12.30 p.m.</option>
                   <option value="04:00:00 p.m">4.00 p.m.</option>
                   <option value="08:00:00 p.m">8.00 p.m.</option>
                   </select>
                  </div>
                  <br><br>
                   <div class="form-group">
                    <label for="date">Select date</label>
                    <input type="date" name="date" class="form-control"/>

                    <br><br><br><br>

                <input type="submit" class="btn btn-primary "value="Book" name="submit">

            </form>
        </div>





        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>



    </body>
</html>
