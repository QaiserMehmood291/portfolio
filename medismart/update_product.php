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
$id=$_GET['id'];
$run1=mysqli_query($con,"SELECT * FROM `product` WHERE product_id='$id'");
$data1=mysqli_fetch_assoc($run1);
if(isset($_POST['done']))
{
$title=$_POST['name'];
$price=$_POST['price'];
$usage=$_POST['usage'];

$run=mysqli_query($con,"UPDATE `product` SET `name`='$title',`usage`='$usage',`price`='$price' WHERE product_id='$id'");
if($run)
{
alert("Successfully Update Product!");
redirect_to("manage_Product.php");
}
else
{
alert("Failed");
}
}
    ?>

<a style="float:right;margin-top:40px;margin-right:20px;text-decoration:none;" class="btn btn-danger" href="logout.php"><b>Logout</b></a>
<h1 class="text text-capitalize text-center text-primary"><b>Add Product</b></h1>
<div style="width: 600px ;height: 220px;background-color: whitesmoke;border: 1px solid burlywood;margin-left: 300px;padding-right: 100px;border-radius:20px " align="center">
<form method="post" enctype="multipart/form-data">
<div class=" col">
<table align="center">
<tr>
<td> Title:</td>
<td><input type="text" name="name" value="<?php echo $data1['name'];?>" autofocus="" class="form-control"></td>
</tr>
<tr>
<td>Enter Price:</td>
<td><input type="number" name="price" value="<?php echo $data1['price'];?>" class="form-control"><td>
</tr>
<tr>
<td>Enter Usage:</td>
<td><input type="text" name="usage" value="<?php echo $data1['usage'];?>" class="form-control"></td>
</tr>

<tr>
    <td  align="center"><input type="submit" value="Update Product" name="done" class="btn btn-success"></td>
    <td  align="center"><input type="reset" value="Reset" name="done1" class="btn btn-warning" style="height: 40px"></td>
</tr>
</table>
</div>
</form>
</div>
<?php
function alert($text)
{
    echo"<script>alert(\"$text\");</script>";
}
function redirect_to($path)
{
    echo"<script>location=\"$path\";</script>";
}
?>A