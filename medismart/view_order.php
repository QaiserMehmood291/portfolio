<?php
session_start();
include("dbconnection.php");
include("admin_header.php");
$admin_id=$_SESSION["admin_id"];
if(isset($admin_id))
{

}
else{
    header("location:index.php");
    exit();
}
    ?>

<a style="float:right;margin-top:40px;margin-right:20px;text-decoration:none;" class="btn btn-danger" href="logout.php"><b>Logout</b></a>
<h1 class="text text-capitalize text-center text-primary">View Booking Record</h1>
<?php 
  $query="SELECT * FROM `order` ";
  $run=mysqli_query($con,$query);
  
 
  
  ?>
      <table align="center" style="margin-top:20px;width:90%;background-color: wheat" class="table table-striped table-bordered">
          <caption style="border: 1px solid gray;background-color: aquamarine"><b> Order Detail</b></caption>
       <tr>
       <th>S.No</th>
       <th>User Name</th>
       <th>product Name</th>
       <th> Price</th>
       <th>Usage</th>
       
       </tr>
        <?php
        $i=1;
       
        while($data=mysqli_fetch_assoc($run))
        { 
            $cart_id=$data['cart_id'];
            
  $query1="SELECT * FROM `add_to_cart` where cart_id='$cart_id' ";
  $run1=mysqli_query($con,$query1);
  $data1=mysqli_fetch_assoc($run1);
  $product_id=$data1['product_id'];
    $user_id=$data1['user_id'];
    $query2="SELECT * FROM `user` where user_id='$user_id' ";
  $run2=mysqli_query($con,$query2);
  $data2=mysqli_fetch_assoc($run2);
  $query3="SELECT * FROM `product` where product_id='$product_id' ";
  $run3=mysqli_query($con,$query3);
  $data3=mysqli_fetch_assoc($run3);
            ?>
            <tr>
                <td><?php echo $i++;?></td>
                <td><?php echo $data2['name']; ?></td>
                <td><?php echo $data3['name']; ?></td>
                
                <td><?php echo $data3['price']; ?></td>
                <td><?Php echo $data3['usage']; ?></td>
              
                </tr>
            <?php
        }
    
        
       ?>
            </tr>
        </table>
    