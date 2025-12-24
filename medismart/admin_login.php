<?php
include("header.php");
include("dbconnection.php");
session_start();

if(isset($_SESSION['admin_id']))
{
    header("location:admin_welcome.php");
    exit();
}
?>
<h1 class="text text-center" style="color:purple"><b>Login Panel</b></h1>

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
                           
                            
                            <option value="Admin">Admin</option>
                        </select></th>
                </tr>
                <tr>
                    <th><span style="margin-left:90px;"><input type="submit" value="Log In" name="done"></sapn></th>
                </tr>
            </table>  
        </form>
</div>
    </body>
</html>
<?php 
if(isset($_POST["done"]))
{
    $email=$_POST["cemail"];
    $password=$_POST["passwd"];
    $status=$_POST['status'];
    
    
    
    if($status=='Admin')
    {
    $query2="SELECT * FROM `admin` WHERE email='$email' AND password='$password'";
    $run2=mysqli_query($con,$query2);
    $row2=mysqli_num_rows($run2);
    if($row2<1)
    {
      alert("Email and Password is not Correct");
    }
    else
    {
        $data2=mysqli_fetch_assoc($run2);
        $id1=$data2['admin_id'];
        $_SESSION['admin_id']=$id1;
        alert("Welcome");
        redirect_to("adminwelcome.php");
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




