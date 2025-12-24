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

<a style="float:right;margin-top:10px;margin-right:20px;text-decoration:none;" class="btn btn-danger" href="logout.php"><b>Logout</b></a>
<a style="margin:20px"; class="btn btn-danger" href="add_product.php">Add Product</a>
<h1 class="text text-capitalize text-center text-primary"><b>Manage Product</b></h1>
<?php 
  $query="SELECT * FROM `Product`  ";
  $run=mysqli_query($con,$query);
  $row=mysqli_num_rows($run);
  
  if($row>=1)
  {
  ?>
      <table align="center" style="margin-top:10px;width:90%;background-color: wheat" class="table table-striped table-bordered">
          <caption style="border: 1px solid gray;background-color: whitesmoke"><b>Product Details List</b></caption>
          <tr >
       <th>S.No</th>
       <th>Name</th>
       <th> Price</th>
       <th>Usage</th>
       
       <th style="text-align:center">Action</th>
       </tr>
        <?php
        $i=1;
        while($data=mysqli_fetch_assoc($run))
        { 
            
            ?>
            <tr>
                <td><?php echo $i++;?></td>
                <td><?php echo $data['name']; ?></td>
                <td><?php echo $data['price']; ?>/RS</td>
                <td><?php echo $data['usage']; ?></td>
               
                <td align="center"><a href="update_product.php?id=<?php echo $data['product_id'];?>" class="btn btn-warning">Update Product</a>
                <a href="Delete_product.php?id=<?php echo $data['product_id'];?>" class="btn btn-warning">Delete Product</a>
                    </td>
             </tr>
        <?php
        }?>
        </table>
    <?php 
    }
	else
	{
		echo "<h1 class=heading>No record is Found</h1>";
		
	}
    ?>