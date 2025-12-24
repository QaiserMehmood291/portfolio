<?php 
session_start();
$admin_id=$_SESSION["admin_id"];
$user_id=$_SESSION["user_id"];
if((isset($admin_id)) OR (isset($user_id)))
{
   session_destroy();
   header("location:index.php");
}
else{
    header("location:index.php");
    exit();
}

 ?>
