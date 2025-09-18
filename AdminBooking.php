<DOCTYPE html>
<html>
<head>
   <title> Admin Booking </title>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

    <link href="CSS/AdminBooking.css" rel="stylesheet">
</head>
    

<?php #include(), require(), include_once(), require_once()
include('DB_Operation.php');

?>
    <body>
    <h1>Admin Bookings</h1>
      <?php
      $msg="";
      $id="";
      $users="";
      $email="";
      $movie="";
      $seat="";
      $time="";
      $date="";



if(isset($_POST['btnAdd'])){
    $id= $_POST['txtID'];
 $users= $_POST['txtName'];
$email = $_POST['txtEmail'];
$movie = $_POST['txtMovie'];
$seat = $_POST['txtSeat'];

$time = $_POST['txtTime'];

$date = date('Y-m-d',strtotime($_POST['txtDate']));


$sql = "INSERT INTO booking VALUES ('$id','$users','$email' , '$movie','$seat','$time','$date')";
if(mysqli_query($conn,$sql)){
    $msg ="User Record Inserted";
}else{
    $msg=mysqli_error($conn);
}

}


if(isset($_POST['btnFind'])){
    $id = $_POST['txtID'];
$sql = "SELECT* FROM booking WHERE id='$id'";

$result =mysqli_query($conn, $sql);

if(mysqli_num_rows($result)>0){
    $row = mysqli_fetch_row($result);
    $users = $row[1];
    $email = $row[2];
    $movie = $row[3];
    $seat = $row[4];
    $time = $row[5];
    $date = $row[6];




}else{
    $msg = "User Record Not Found!";
}

}


if(isset($_POST['btnUpdate'])){
    $id= $_POST['txtID'];
   $users = $_POST['txtName'];
   $email = $_POST['txtEmail'];
   $movie = $_POST['txtMovie'];
   $seat= $_POST['txtSeat'];
   $time= $_POST['txtTime'];
   $date = date('Y-m-d',strtotime($_POST['txtDate']));

   $sql= "UPDATE booking SET full_name=('$users'),email=('$email'),movie=('$movie'),seat=('$seat'),time=('$time'),date=('$date') WHERE id='$id'";
   if(mysqli_query($conn, $sql)){
    $msg ="User Record Updated";
   }else{
    $msg= mysqli_error($conn);

   }
}



if(isset($_POST['btnDelete'])){
    $id = $_POST['txtID'];
    $sql = "DELETE FROM booking WHERE id='$id'";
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
$movie="";
$seat="";
$time="";
$date="";
}

?>
     <form method="post">
        <table>

        <tr>
                <td><lable>ID: </lable></td>
                <td><input type="text" name="txtID" value=<?php echo $id ;?>> </td>
           </tr>

        <tr>
                <td><lable>Full Name: </lable></td>
                <td><input type="text" name="txtName" value=<?php echo $users ;?>> </td>
           </tr>

            <tr>
                <td><lable>Email: </lable></td>
                <td><input type="email" name="txtEmail" value=<?php echo $email ;?>> </td>
           </tr>

           <tr>
                <td><lable>Movie: </lable></td>
                <td><input type="text" name="txtMovie" value=<?php echo $movie ;?>> </td>
           </tr>

           <tr>
                <td><lable>Seat: </lable></td>
                <td><input type="text" name="txtSeat" value=<?php echo $seat ;?>> </td>
           </tr>

           <tr>
                <td><lable>Time: </lable></td>
                <td><input type="time" name="txtTime" value=<?php echo $time ;?>> </td>
           </tr>

           <tr>
                <td><lable>Date: </lable></td>
                <td><input type="date" name="txtDate" value=<?php echo $date ;?>> </td>
           </tr>
           <tr>
            <td colspa="2" ><lable style="color:red;"><?php echo $msg; ?></lable></td>
          </tr>

          <tr>
            <td colspan="2">
                <input type="submit" name="btnAdd" value="Add">
                <input type="submit" name="btnFind" value="Find">
                <input type="submit" name="btnUpdate" value="Update">
                <input type="submit" name="btnDelete" value="Delete">
                <input type="submit" name="btnClear" value="Clear">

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
        $sql = "SELECT * FROM booking";
        $result = mysqli_query($conn,$sql);
        if(mysqli_num_rows($result)>0){


      
   
?>
<table> 
    <tr>
        <th>id</th>
        <th>fullname</th>
        <th>email</th>
        <th>movie</th>
        <th>seat</th>

        <th>time</th>
        <th>date</th>
</tr>

<?php
    while($row = mysqli_fetch_assoc($result)){
        ?>
        <tr>
     <td> <?php echo $row['id'];?></td>
     <td> <?php echo $row['full_name'];?></td>
     <td> <?php echo $row['email'];?></td>
     <td><?php echo $row['movie'];?></td>
     <td><?php echo $row['seat'];?></td>
     <td><?php echo $row['time'];?></td>
     <td><?php echo $row['date'];?></td>

    </tr>

        <?php

    }
?>
</table>
     <?php
       }
     }
     ?>

</body>
</html>
