<!DOCTYPE html>
<html lang="en">
<head>
<title>Admin Dashboard</title>
<meta charset="UTF-8">
<link href="CSS/Admin.css" rel="stylesheet">
<link rel= "stylesheet" href= "https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css" >
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

</head>
<body>
 <div class="sidebar">
    <div class="sidebar-brand">
       <h1><span class="lab la-accusoft"></span>Cineplex</h1>
    </div>

 <div class="sidebar-menu">
    <ul>
        <li>
            <a href="Home.php" class="active"><span class="las la-igloo"></span>
            <i class='bx bxs-like bx-flashing'></i>
            <span>Home</span></a>
        </li>

        <li>
            <a href="User.php"><span class="las la-users"></span>
            <i class='bx bxs-like bx-flashing'></i>
            <span>Members</span></a>
        </li>
        
        <li>
            <a href="AdminBooking.php"><span class="las la-clipboard-list"></span>
            <i class='bx bxs-like bx-flashing'></i>
            <span>Booking</span></a>
        </li>

        <li>
            <a href="AdminMovie.php"><i class='bx bx-camera-movie'></i>
            <i class='bx bxs-like bx-flashing'></i>
            <span>Movies</span></a>
        </li>

        
        <li>
            <a href="Theater.html"><i class='bx bxs-film'></i>
            <i class='bx bxs-like bx-flashing'></i>
            <span>Threater</span></a>
        </li>

         
        <li>
            <a href="Parking.html"><i class='bx bxs-parking'></i>
            <i class='bx bxs-like bx-flashing'></i>
            <span>Parking</span></a>
        </li>

         
        <li>
            <a href="AboutUs.html"><i class='bx bxs-bookmark-alt-minus'></i>
            <i class='bx bxs-like bx-flashing'></i>
            <span>About Us</span></a>
        </li>

          
        <li>
            <a href="Contact.php"><i class='bx bxs-contact'></i>
            <i class='bx bxs-like bx-flashing'></i>
            <span>Contacts</span></a>
        </li>
    </ul>
 </div>

 <div class="main-content">
    <header>
    
        <h1>
            <label for="Dashboard">
                <span class="las la-bars"></span>
            </label>
            Dashboard
        </h1>
        

        <div class="search-wrapper">
            <span class="las la-search"></span>
            <input type="search" placeholder="Search here"/>
        </div>

        <div class="user-wrapper">
           <img src="Images/cine.jpg"  width="40px" height="40px"  alt=""> 
            <div>
               <h4>John Doe</h4>
               <small>Super Admin</small>
            </div>
        </div>
    </header>

     <main>

        <div class="cards">
           <div class="card-single1"></div>
           <div>
            <h1>54</h1>
            <span>Customers</span>
           </div>
           <div>
                <span class="las la-users"></span>
           </div>
</div>


        
           <div class="card-single2"></div>
           <div>
            <h1>79</h1>
            <span>Projects</span>
           </div>
           <div>
                <span class="las la-clipboard"></span>
           </div>
       

        
        <div class="card-single3"></div>
           <div>
            <h1>124</h1>
            <span>Movies</span>
           </div>
           <div>
                <span class="las la-shipping-bag"></span>
           </div>
       

         
        <div class="card-single4"></div>
           <div>
            <h1>$6k</h1>
            <span>Income</span>
           </div>
           <div>
                <span class="las la-google-wallet"></span>
           </div>
        </div>




    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>

</body>
</html>