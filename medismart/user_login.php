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
<div container>
<h1 class="text text-center" style="color:purple"><b>Login Panel</b></h1>

    <div class="col-sm-8">
<div style="width: 550px ;height: 330px;background-color: whitesmoke;border: 1px solid burlywood;margin-left: 530px;padding-right: 100px" align="center">
        <form method="post">
            <table>
                <tr>
                    <th>Email:</th><tr>
                    <tr><th><input type="email" name="cemail" required placeholder="Please Enter your Email"></th>
                </tr>
                <tr>
                    <th>Password:</th><tr>
                <tr><th><input type="password" name="passwd" required placeholder="Please Enter your password"></th>
                </tr>
                <tr>
                    <th>Login As:</th></tr>
                    <tr><th><select  name="status">
                           
                            <option value="User">User</option>
                         
                        </select></th>
                </tr>
                <tr>
                    <th><span style="margin-left:90px;"><input type="submit" value="Log In" name="done"></sapn></th>
                </tr>
            </table>  
        </form>
</div>
</div>
    </body>

</div>
<div class="col-sm-4">
<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Earum laboriosam laborum rerum deleniti similique est id ipsam sequi veniam commodi! In fuga repudiandae atque dolor minima veritatis laborum modi quo.</p>
</div>
</html>
<?php 
if(isset($_POST["done"]))
{
    $email=$_POST["cemail"];
    $password=$_POST["passwd"];
    $status=$_POST['status'];
    
     if($status=='User')
    {
    $query1="SELECT * FROM `user` WHERE email='$email' AND password='$password' AND status='Approve'";
    $run1=mysqli_query($con,$query1);
    $row1=mysqli_num_rows($run1);
    if($row1<1)
    {
      alert("Email and Password is not Correct");
    }
    else
    {
        $data1=mysqli_fetch_assoc($run1);
        $id=$data1['user_id'];
        $_SESSION['user_id']=$id;
        alert("Welcome");
        redirect_to("user_welcome.php");
    }
    }
    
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




