<!DOCTYPE html>

<html lang="en">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

    <link href="CSS/AdminLogin.css" rel="stylesheet">

</head>

<br><br>
<body>
<div class="login-box">
      <?php
if(isset($_POST["login"])){
  $email = $_POST["email"];
  $password = $_POST["password"];
  require_once "DB_Operation.php";
  $sql="SELECT * FROM admin WHERE email = '$email'";
  $result = mysqli_query($conn,$sql);
  $user = mysqli_fetch_array($result,MYSQLI_ASSOC);
  if($user){
     if(password_verify($password,$user["password"])){
    
      session_start();
      $_SESSION["admin"] ="yes";
      header("Location:Admin.php");
      die();
     }else{
    echo "<div class='alert  alert-danger'>Password does not match</div>";

     }

  }else{
    echo "<div class='alert  alert-danger'>Email does not exsist</div>";
  }
}
      ?>
        <h1>Admin Login</h1>
        <form action="AdminLogin.php" method="post">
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
            
           <br><br>
           <div class="form-btn">
            <input type="submit" value="Login" name="login" class="btn btn-primary">

            <div class>
            <span><img src="Images/log.png" class="pic"></span>
            </div>
         
            <a href="AdminRegister.php">Register Here</a>
        </form>
    </div>











<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <script src="https://unpkg.com/boxicons@2.1.4/dist/boxicons.js"></script>
</body>
</html>