<?php
session_start();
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



<?php 
  $query="SELECT * FROM `add_to_cart` where user_id='$user_id' ";
  $run=mysqli_query($con,$query);
  $row=mysqli_num_rows($run);
  $sum=0;
  if($row>=1)
  {
  ?>
      <h1 class="text text-capitalize text-center text-primary"><b>View Cart Panel</b></h1>
     <a href="customer_welcome.php" class="btn btn-danger" style="margin-left: 350px;margin-top:0px;">Edit Cart</a>
      <table align="center" style="margin-top:10px;width:80%;background-color: darkgrey" class="table table-striped table-bordered">
          <caption style="border: 1px solid gray;background-color: lightpink"><b>Cart Items List</b></caption>
          <tr >
       <th>S.No</th>
       <th> Title</th>
       <th> Price</th>
       <th>Usage</th>
       
       <th style="text-align:center">Action</th>
       </tr>
        <?php
        $i=1;
        while($data=mysqli_fetch_assoc($run))
        { 
            $product_id=$data['product_id'];
            $run2=mysqli_query($con,"SELECT * FROM `product` where product_id='$product_id'");
            $data2=mysqli_fetch_assoc($run2);
            ?>
            <tr>
                <td><?php echo $i++;?></td>
                <td><?php  
                echo $data2['name'];
            
                ?></td>
                
                <td><?php echo $data2['price']; ?></td>
                <td><?php echo $data2['usage']; ?></td>
                
               <?php $sum=$sum+$data2['price']; 
               ?>
                <td align="center"><a href="delete_cart_item.php?id=<?php echo $data['cart_id'];?>" class="btn btn-warning">Remove Item</a>
                   <a href="buy.php?id=<?php echo $data['cart_id'];?>" class="btn btn-warning">Place Order</a>
                   
             </tr>
             
        <?php
        }?>
        </table>
    <?php 
    $_SESSION['total_amount']=$sum;
    }
	else
	{
		echo "<h1 class=heading><b>No Item is Found</b></h1>";
		
	}
    ?>