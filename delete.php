<?php
$mysqli = new mysqli("localhost","certshre_school_new","8hNl&#VXKB^h","certshre_school_news");
$sql = "DELETE FROM teacher_tbl WHERE id='" . $_GET["id"] . "'";

if(mysqli_query($mysqli, $sql)){
    echo "<script>alert(Record Delete Successfully)</script>";
    header("location:https://srsglobalschool.com/our-teacher-staff");
} else{
    echo "<script>alert(are you sure you want to delete this record)</script>" . mysqli_error($mysqli);
    header("Location: insert.php");
}
mysqli_close($mysqli);
?>
