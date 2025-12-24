<?php
session_start();
include("dbconnection.php");
$user_id=$_SESSION["user_id"];
if(isset($user_id))
{

}
else{
    header("location:index.php");
    exit();
}
   $id=$_GET['id'];
$query="INSERT INTO `order`( `cart_id`) VALUES ('$id')";
$run=mysqli_query($con,$query);
if($run)
{
alert("Successfully DOrder Placed");
redirect_to("user_welcome.php");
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