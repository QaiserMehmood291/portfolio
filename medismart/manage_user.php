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
<h1 class="text text-capitalize text-center text-primary"><b>Manage User</b></h1>
<?php 
  $query="SELECT * FROM `user` ";
  $run=mysqli_query($con,$query);
  $row=mysqli_num_rows($run);
  
  if($row>=1)
  {
  ?>
      <table align="center" style="margin-top:20px;width:95%;background-color: wheat" class="table table-striped table-bordered">
          <caption style="border: 1px solid gray;background-color: whitesmoke"><b>User detail</b></caption>
          <tr >
       <th>S.No</th>
       <th> Name</th>
       <th> Email</th>
       <th>CNIC</th>
       <th>Picture</th>
       <th style="text-align:center">Action</th>
       </tr>
        <?php
        $i=1;
        while($data=mysqli_fetch_assoc($run))
        { 
            $status=$data['status'];
            ?>
            <tr>
                <td><?php echo $i++;?></td>
                <td><?php echo $data['name']; ?></td>
                <td><?php echo $data['email']; ?></td>
                <td><?php echo $data['cnic']; ?></td>
                <td><img src="<?php echo $data['pic']; ?>" width="100px" height="100px"> </td>
                <?php 
                if($status=="Approve")
                {?>
                <td align="center"><a href="block_user.php?id=<?php echo $data['user_id'];?>" class="btn btn-warning">Block User</a>
                </td><?php
                }
                else
                {?>
                <td>
                <a href="unblock_user.php?id=<?php echo $data['user_id'];?>" class="btn btn-warning">UNBlock User</a>
                    </td>
                    <?php
                }?>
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