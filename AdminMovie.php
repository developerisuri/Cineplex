<!DOCTYPE html>

<html>

    <head>

        <title>Admin Movies</title>
        <meta charset="UTF-8">
<link href="CSS/AdminMovie.css" rel="stylesheet">
<link rel= "stylesheet" href= "https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css" >
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

</head>

<?php

include 'DB_Operation.php';


?>

<body>

<h1>Admin Movies</h1>

<?php
  $msg="";


if(isset($_POST['btnAdd'])){
    $location = "movies/";
    $maxSize = 500000; //100kb
    $checked = true;
    $fileExt = array('jpg','jpeg','png');
  
    $name = basename($_FILES['movieUpload']['name']);
    $temp_name =$_FILES['movieUpload']['tmp_name'];
    $size = $_FILES['movieUpload']['size'];
    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));

    /* echo $name . "<br>";
     echo $type . "<br>";
     echo $size . "<br>";
     echo $ext . "<br>";*/

      if(file_exists($location.$name)){
        $msg="File already Exists";
        $checked = false;
      }

      if($size>$maxSize){
       $msg=" File is too large ";
        $checked = false;
      }

      if(!in_array($ext,$fileExt)){
        $msg=" Invalid File Type ";
        $checked = false;

      }

     if($checked){
        $id = $_POST['txtID'];
        $title = $_POST['txtTitle'];
        $time = $_POST['txtTime'];
        $theater = $_POST['txtTheater'];
        $book = $_POST['txtBook'];
        $link = $_POST['txtLink'];

        $path = $location.$name;

        $sql = "INSERT INTO movies VALUES ($id, '$title', '$path','$time','$theater','$book','$link')";
        if(mysqli_query($conn, $sql)){
            move_uploaded_file($temp_name,$location);
            $msg="Movie Record Insered.... ";
        }else{
            $msg =mysqli_error($conn);
        }
     }
   }
?>
   
    <form method="post" enctype="multipart/form-data">
        <table>
            <tr>
                <td><lable>Movie ID: </lable></td>
                <td><input type="text" name="txtID"></td>
            </tr>

            <tr>
                <td><lable>Movie Title: </lable></td>
                <td><input type="text" name="txtTitle"></td>
            </tr>

            <tr>
                <td><lable >Movie Poster: </lable></td>
                <td><input type="file" name="movieUpload"></td>
            </tr>

            <tr>
                <td><lable >Time: </lable></td>
                <td><input type="text" name="txtTime"></td>
            </tr>

            <tr>
                <td><lable >Theater: </lable></td>
                <td><input type="text" name="txtTheater"></td>
            </tr>

            <tr>
                <td><lable >Book: </lable></td>
                <td><input type="text" name="txtBook"></td>
            </tr>

            <tr>
                <td><lable >Link: </lable></td>
                <td><input type="text" name="txtLink"></td>
            </tr>


             <tr>
                <td colspan="2"><lable><?php echo $msg; ?></lable></td>
            </tr>

            <tr>
                <td colspan="2"><input type="submit" name="btnAdd" value="Add"></td>
            </tr>

            
            <tr>
                <td colspan="2"><input type="submit" name="btnView" value="View"></td>
            </tr>
    </form>
    <?php
      if(isset($_POST['btnView'])){
        $sql = "SELECT path FROM movies";
        $result = mysqli_query($conn,$sql);
        if(mysqli_num_rows($result)>0){
            while($movies = mysqli_fetch_row($result)){

            ?>
             <img src ="<?php echo $movies[0];?>" style="width:250px; height=150px; margin:10px">
             <?php
        }
        }
    }

?>
    </body>
    </html>

