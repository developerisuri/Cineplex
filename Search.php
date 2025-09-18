<?php
include('DB_Operation.php');

?>

<!DOCTYPE html>
<html lang="en">
    <head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible"content="IE=edge">
    <meta name="viewport" content="width=device-width,
    initial-scale=1.0">
    
    <link href="CSS/Search.css" rel="stylesheet">

    <title>Search</title>

    </head>
    <body>
   


<div class="container  my-5" >
    <h1><div class="p-3 mb-2 bg-warning text-dark">Movie Search</div></h1>
    <img src="Images/bob.jpg" class="Image">
    <br><br><br><br>

  <form method="post">
      <input type="text" placeholder="Search data"  name="search">
      <button class="btn btn-dark btn-sm" name="submit">Search</button>
       
  </form>

  <div class="container my-5">
    <table class="table">
     <?php
    if((isset($_POST['submit']))){
        $search=$_POST['search'];
        $sql = "SELECT* FROM movies WHERE id='$search'
        or title='$search' or time='$search'";
        ;


       $result=mysqli_query($conn,$sql);
        if($result){
        if(mysqli_num_rows($result)>0){
          echo '<thead>
          <tr>
          <th>ID </th>
          <th>Title</th>
          <th>Time</th>
          </tr>
          </thread>
          ';
          $row=mysqli_fetch_assoc($result);
          echo 'tbody>
          <tr>
        
          <td>'.$row['id'].'</td>
          <td>'.$row['title'].'</td>
           <td>'.$row['time'].'</td>
           

          <tr>
          </tbody>';
          
        
        }else{
            echo '<h2 class=:text-danger>Data not Found </h2>';

        }

        }

    }

?>




    </table>


</div>





    </body>
</html>