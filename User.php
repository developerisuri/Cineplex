

<DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
       <link href="CSS/User.css" rel="stylesheet">
   <title> User </title>
</head>
    

<?php #include(), require(), include_once(), require_once()
include('DB_Operation.php');

?>
    <body>
    

        <div class="user-box">
        <h1>Admin Members</h1>
      <?php
      $msg="";
      $id="";
      $users="";
      $email="";
      $password="";



if(isset($_POST['btnAdd'])){
    $id= $_POST['txtID'];
 $users= $_POST['txtName'];
$email = $_POST['txtEmail'];
$password = $_POST['txtPassword'];
$sql = "INSERT INTO users VALUES ('$id','$users','$email' , SHA1('". $password."'))";
if(mysqli_query($conn,$sql)){
    $msg ="User Record Inserted";
}else{
    $msg=mysqli_error($conn);
}

}

if(isset($_POST['btnFind'])){
    $id = $_POST['txtID'];
$sql = "SELECT* FROM users WHERE id='$id'";

$result =mysqli_query($conn, $sql);

if(mysqli_num_rows($result)>0){
    $row = mysqli_fetch_row($result);
    $users = $row[1];
    $email = $row[2];
    $password = $row[3];



}else{
    $msg = "User Record Not Found!";
}

}

if(isset($_POST['btnUpdate'])){
    $id = $_POST['txtID'];
    $users = $_POST['txtName'];
    $email = $_POST['txtEmail'];
   $password = $_POST['txtPassword'];
   $sql= "UPDATE users SET full_name=('$users'),email=('$email'),password=SHA1('". $password."') WHERE id=('$id')";
   if(mysqli_query($conn, $sql)){
    $msg ="User Record Updated";
   }else{
    $msg= mysqli_error($conn);

   }
}




if(isset($_POST['btnDelete'])){
    $id = $_POST['txtID'];
    $sql = "DELETE FROM users WHERE id='$id'";
    if(mysqli_query($conn, $sql)){
        $msg ="User Record Deleted";
       }else{
        $msg= mysqli_error($conn);
    
       }
}

if(isset($_POST['btnClear'])){
$msg="";
$id="";
$users="";
$email="";
$password="";
}

?>
     <form method="post">
     <div class="form group">
        <table>

        
        <tr>
                <td><lable>ID: </lable></td>
                <td><input type="text" name="txtID" value=<?php echo $id ;?>> </td>
           </tr>
        </div>

          
        <tr>
       
                <td><lable>Full Name: </lable></td>
                <td><input type="text" name="txtName" value=<?php echo $users ;?>> </td>
           </tr>
           </div>

          
        
            <tr>
                <td><lable>Email: </lable></td>
                <td><input type="email" name="txtEmail" value=<?php echo $email ;?>> </td>
           </tr>
           </div>

           
           <tr>
                <td><lable>Password: </lable></td>
                <td><input type="password" name="txtPassword" value=<?php echo $password ;?>> </td>
           </tr>
           </div>

           
           <tr>
            <td colspa="2" ><lable style="color:red;"><?php echo $msg; ?></lable></td>
          </tr>

          <br><br>
          <tr>
            <td colspan="2">
                <input type="submit" name="btnAdd" value="Add"><br><br>
                <input type="submit" name="btnFind" value="Find"><br><br>
                <input type="submit" name="btnUpdate" value="Update"><br><br>
                <input type="submit" name="btnDelete" value="Delete"><br><br>
                <input type="submit" name="btnClear" value="Clear"><br><br>

            </td>
            </tr>

            <tr>
                <td colspan="2"><input type="submit" name="btnViewAll" value="View All">
                  </td>
</tr>
</table>
</form>

<br>


<?php 
    if(isset($_POST['btnViewAll'])){
        $sql = "SELECT * FROM users";
        $result = mysqli_query($conn,$sql);
        if(mysqli_num_rows($result)>0){


      
   
?>
<table> 
    <tr>
        <th>id</th>
        <th>fullname</th>
        <th>email</th>
        <th>Password</th>
</tr>

<?php
    while($row = mysqli_fetch_assoc($result)){
        ?>
        <tr>
     <td> <?php echo $row['id'];?></td>
     <td> <?php echo $row['full_name'];?></td>
     <td> <?php echo $row['email'];?></td>
     <td><?php echo $row['password'];?></td>

    </tr>

        <?php

    }
?>
</table>
     <?php
       }
     }
     ?>
        </div>
</body>
</html>
