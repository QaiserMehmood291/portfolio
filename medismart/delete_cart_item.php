<?php
session_start();
include("dbconnection.php");
$customer_id=$_SESSION["user_id"];
if(isset($customer_id))
{

}
else{
    header("location:index.php");
    exit();
}
   $id=$_GET['id'];
$query="DELETE FROM `add_to_cart` WHERE cart_id='$id'";
$run=mysqli_query($con,$query);
if($run)
{
alert("Successfully Delete the food item From Cart");
redirect_to("view_cart.php");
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