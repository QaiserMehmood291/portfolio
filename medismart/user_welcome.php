<?php
session_start();
error_reporting(0);
include("dbconnection.php");
include("user_header.php");
$user_id=$_SESSION["user_id"];
if(isset($user_id))
{

}
else{
    header("location:index.php");
    exit();
}
    ?>

<a style="float:right;margin-top:20px;margin-right:20px;text-decoration:none;" class="btn btn-danger" href="logout.php"><b>Logout</b></a>
<h1 class="text text-capitalize text-center text-primary"><b>user welcome</b></h1>

<?php
 $query="SELECT * FROM `product`";
$run= mysqli_query($con, $query);
if($run)
{
while($data= mysqli_fetch_assoc($run))
{
    
    ?>
<div style="display: flex;display: inline-block;margin-left: 40px;margin-top: 20px;width: 17%;color: darkred;background-color:lightyellow;border: 1px solid darkkhaki;padding: 10px;">
              

            <p style="display: inline-block"> Title: <b><?php echo $data['name']; ?></b></p><br>
            <p style="display: inline-block">Usage: <b><?php echo $data['usage']; ?></b></p><br>
            <p style="display: inline-block">Price:<b> <?php echo $data['price']; ?></b></p><br>
            
           
             <a href="add_to_cart.php?id=<?php echo $data['product_id'];?>" class="btn btn-success" style="margin-left:10px;" >Add To Cart</a>
            
       <br>
       </div>
             <?php 
}
}
 ?>