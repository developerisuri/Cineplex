<!DOCTYPE html>
<html>

    <head>
       <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Regsiter</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <link href="CSS/SignIn.css" rel="stylesheet">

    </head>

    <body>
    <div class = "signup-box">
          <?php
          if(isset($_POST["submit"])){
            $username = $_POST["username"];
            $email= $_POST["email"];
            $password = $_POST["password"];
           
            $passwordHash = password_hash($password,PASSWORD_DEFAULT);

            $errors = array();

            if(empty($username) OR empty($email) OR empty($password)){
              array_push($errors,"All fields are required");

            }
            
          
           if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
            array_push($errors,"Email is not valid");

           }
          
           
           if (strlen($password)<8){
            array_push($errors,"Password must be at least 8 characters long");

           }

          
           require_once"DB_Operation.php";
           $sql= "SELECT * FROM admin WHERE email = '$email'";
           $result = mysqli_query($con,$sql);
           $rowCount =mysqli_num_rows($result);
           if($rowCount>0){
            array_push($errors,"Email already exists!");
           }
           if(count($errors)>0){
            foreach($errors as $error){
              echo "<div class= 'alert alert-danger'>$error</div>";
            }
           }else{
            
            $sql="INSERT INTO admin(username,email,password) VALUES (?,?,?)";
            $stmt= mysqli_stmt_init($con);
            $prepareStmt=mysqli_stmt_prepare($stmt,$sql);
            if($prepareStmt){
              mysqli_stmt_bind_param($stmt,"sss",$username,$email,$passwordHash);
              mysqli_stmt_execute($stmt);
              echo"<div class='alert alert-success'>You are Registered Successfully</div>";
            }else{
              die("Something went wrong");

            }
           }
           
            
          }
          
          ?>

    <h1>Register</h1>
            
            <form action="AdminRegister.php" method="post">
              <div class="form group">
                <label>User Name</label>
                <input type="text" class="form-control" name="username" placeholder="User Name">
                <div class="form group">
                <label>Email</label>
                <input type="email"  class="form-control" name="email" placeholder="Email">
                
                <div class="form group">
                <label>Password</label>
                <input type="password"  class="form-control" name="password" placeholder="Password">
                
                <div class="form btn">
                <input type="submit" class="btn btn-primary "value="Register" name="submit">

            </form>
        </div>





    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>


    </body>
</html>