<?php
include("header.php");
include("dbconnection.php");
if(isset($_POST['done']))
{
$name=$_POST['full_name'];
$email=$_POST['email'];
$password=$_POST['password'];
$about_me=$_POST['about_me'];
$study_program=$_POST['study_program'];
$cnic=$_POST['cnic'];
$filename=$_FILES["pic"]["name"];
    $tempname=$_FILES["pic"]["tmp_name"];
      $folder="user_img/".$filename;
    move_uploaded_file($tempname,$folder);
$run=mysqli_query($con,"INSERT INTO `user`(`name`, `email`, `pic`, `password`, `cnic`, `study_program`, `about_me`) 
VALUES ('$name','$email','$folder','$password','$cnic','$study_program','$about_me')");
if($run)
{
alert("Successfully Register!");
redirect_to("index.php");
}
else
{
alert("Failed");
redirect_to("user_register.php");
}
}
?>
<?php
function alert($text)
{
    echo"<script>alert(\"$text\");</script>";
}
function redirect_to($path)
{
    echo"<script>location=\"$path\";</script>";
}
?>
<html>
<head>
<title>Registration</title>
<link rel="stylesheet" href="stylesheet.css">
</head>

<body>

<h1 class="text text-center" style="color:purple"><b>User Registration Panel</b></h1>
<div style="width: 700px ;height: 550px;background-color: whitesmoke;border: 1px solid burlywood;margin-left: 300px;border-radius:20px;padding-right: 100px " align="center">
<form  method="POST" enctype="multipart/form-data" onsubmit="return validateForm()">
      
      <table>
        <tr>
            <td> Name</td>
            <td>
      <input type="text" name="full_name" id="full_name" required>
</td>
</tr>
<tr>
            <td> Email</td>
            <td>
     
      <input type="email" name="email" id="email" required>
</td>
</tr>
<tr>
  <td>
      Select Picture:</td>
      <td>
      <input type="file" name="pic" id="display_picture" accept=".jpg, .jpeg, .png" required>
</td>
</tr>
      <tr>
        <td>
          Password:</td>
          <td>

      <input type="password" name="password" id="password" required>
</td>
</tr>
<tr>
  <td>
      CNIC:</td>
      <td>
      <input type="text" name="cnic" id="cnic" maxlength="13" required>
</td>
</tr>
<tr>
  <td>
      Study Program:</td>
<td>
  
      <select name="study_program" id="study_program" required>
        <option value="">-- Select --</option>
        <option value="BSCS">BSCS</option>
        <option value="BSIT">BSIT</option>
        <option value="BSSE">BSSE</option>
        <option value="BSDS">BSDS</option>
        <option value="BSMGT">BSMGT</option>
        <option value="BSAI">BSAI</option>
        <option value="MCS">MCS</option>
        <option value="MIT">MIT</option>
        <option value="ADPCS">ADPCS</option>
        <option value="MSCS">MSCS</option>
      </select>
</td>
</tr>
<tr>
  <td>
      About Me:</td>
      <td>
      <textarea name="about_me" id="about_me" rows="4" required></textarea>
</td>
</tr>
<tr>
  <td colspan=2>
      <input type="submit" name="done" value="SignUp" class="btn btn-primery">
</td>

</tr>
</table>
    </form>
  </div>

  <script>
    function validateForm() {
      const fullName = document.getElementById("full_name").value.trim();
      const password = document.getElementById("password").value;
      const cnic = document.getElementById("cnic").value;
      const fileInput = document.getElementById("display_picture");

      const namePattern = /^[A-Za-z]{3,12}$/;
      const passwordPattern = /^(?=.*[A-Z])(?=.*[!@#$%^&*()_+{}[\]:;<>,.?/~`])[A-Za-z\d!@#$%^&*()_+{}[\]:;<>,.?/~`]{8,}$/;
      const cnicPattern = /^\d{13}$/;
      const fileExt = /\.(jpg|jpeg|png)$/i;

      if (!namePattern.test(fullName)) {
        alert("Full Name must be 3-12 letters with no spaces.");
        return false;
      }

      if (!passwordPattern.test(password)) {
        alert("Password must be at least 8 characters, with 1 uppercase and 1 special character.");
        return false;
      }

      if (!cnicPattern.test(cnic)) {
        alert("CNIC must be exactly 13 digits.");
        return false;
      }

      if (!fileExt.test(fileInput.value)) {
        alert("Only .jpg, .jpeg, .png files are allowed.");
        return false;
      }

      return true;
    }
  </script>
</form>
</div>
<?php
include ("footer.php");
?>
