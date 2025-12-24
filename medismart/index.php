<?php
include("header.php");
include("dbconnection.php");
session_start();
if(isset($_SESSION['customer_id']))
{
    header("location:customer_welcome.php");
    exit();
}

?>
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