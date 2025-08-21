<?php
$mysqli = new mysqli("localhost","certshre_school_new","8hNl&#VXKB^h","certshre_school_news");

if (isset($_POST['submit_btn'])) {
  $tname = $_POST['tname'];
  $designation =$_POST['designation'];
  $image = $_FILES['image']['name'];
  $created_at = $_POST['created_at'];

  $insert_data_query = "INSERT INTO teacher_tbl (tname,designation,image,created_at) VALUES ('$tname','$designation','$image',NOW())";

  $insert_data_query_run = mysqli_query($mysqli, $insert_data_query);

  if ($insert_data_query_run) 
  {
    move_uploaded_file($_FILES["image"]["tmp_name"],"images/".$_FILES['image']['name']);
    echo '<script>alert(Record Save succesfully)</scirpt>';
    header("location:insert.php");
    header("location:https://srsglobalschool.com/our-teacher-staff");
    
  } 
  
  else 
  {
    echo '<script>alert(Record Save succesfully)</scirpt>';
    header("location:insert.php");
  }
}
?>




<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SRS Global School</title>
  <link rel="shortcut icon" href="../images/favicon.png">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
  <!--custome css link add-->
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body style="background-color:#f5f6fa">
    <div class="container">
        <div class="card mt-3 shadow-lg p-3 mb-5 bg-body-tertiary rounded">
            <div class="card-header">  
                <form action="insert.php" method="POST" class="form-group" enctype="multipart/form-data">
                    <div class="" style="background-color:#192a56">
                        <a href="https://srsglobalschool.com/"><img class="bg-light p-1" src="https://srsglobalschool.com/images/logo.png"></a><h2 class="float-end mt-3 me-3 text-light">SRS Global School <span class="text-danger">Our Teachers</span> </h2>
                    </div><hr>
                        
                    <div class="row">
                        <div class="col-4 mt-3 mb-3">
                            <input type="text" class="form-control" placeholder="Name" name="tname" required="">
                        </div>
                        <div class="col-4 mt-3 mb-3">
                            <input type="text" class="form-control" placeholder="Designation" name="designation" required="">
                        </div>
                        <div class="col-4 mt-3 mb-3">
                            <input type="file" class="form-control" name="image" required="">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-danger fw-bold" name="submit_btn">SUBMIT</button>
                </form>
            </div>
            <div class="card-body">
                <table class="table table-striped table-hover table-bordered">
                    <thead>
                        <tr>
                            <th>SR No</th>
                            <th>Teacher Name</th>
                            <th>Designation</th>
                            <th>Image</th>
                            <th>Date Time</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $select_query = "SELECT * FROM teacher_tbl ORDER BY id DESC ";
                            $select_query_run = mysqli_query($mysqli, $select_query);
                        
                            if(mysqli_num_rows($select_query_run)>0)
                                {
                                    foreach($select_query_run as $row)
                                    {
                        ?>
                                <tr>
                                    <td><?php echo $row['id'];?></td>
                                    <td><?php echo $row['tname'];?></td>
                                    <td><?php echo $row['designation'];?></td>
                                    <td><img src="<?php echo "images/". $row['image'];?>" width="80"></td>
                                    <td><?php echo $row['created_at'];?></td>
                                    <td>
                                        <a href="update.php?id=<?php echo $row["id"];?>"><img width="40" src="images/edit.gif"></a>
                                        <a href="delete.php?id=<?php echo $row["id"];?>"><img width="40" src="images/delete.gif"></a>
                                        <a href="https://srsglobalschool.com/our-teacher-staff?id=<?php echo $row["id"];?>"><img width="40" src="images/view.gif"></a>
                                    </td>
                                </tr>
                            
                        <?php
                                    }
                                }
                            else
                            {
                        ?>
                                <tr>
                                    No Recrod Avilable
                                </tr>
                        <?php
                            }
                        ?>
                    </tbody>
                </table>
            </div>
        <div>
    </div>
  
  <!-- custome javascript link -->
  <script src="js/script.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
