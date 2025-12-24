<?php
session_start();
include("dbconnection.php");
$admin_id=$_SESSION["admin_id"];
if(isset($admin_id))
{

}
else{
    header("location:index.php");
    exit();
}
    ?>
<?php 
$customer_id=$_GET['id'];
$run=mysqli_query($con,"UPDATE `customer` SET `status`='Approve' WHERE customer_id='$customer_id'");
if($run)
{
    alert("Registration Request approve successfully");
    redirect_to("adminwelcome.php");

}
?>
<?php
//to get js alert
function alert($text){
    echo "<script>alert(\"$text\");</script>";
}
//to go to locaton
function redirect_to($path){
    echo "<script>location=\"$path\";</script>";
}
?>
