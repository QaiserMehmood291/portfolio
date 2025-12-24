<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Registration</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="form-container">
    <h2>User Registration</h2>
    <form action="register.php" method="POST" enctype="multipart/form-data" onsubmit="return validateForm()">
      
      <label>Full Name:</label>
      <input type="text" name="full_name" id="full_name" required>

      <label>Email:</label>
      <input type="email" name="email" id="email" required>

      <label>Display Picture:</label>
      <input type="file" name="display_picture" id="display_picture" accept=".jpg, .jpeg, .png" required>

      <label>Password:</label>
      <input type="password" name="password" id="password" required>

      <label>CNIC:</label>
      <input type="text" name="cnic" id="cnic" maxlength="13" required>

      <label>Study Program:</label>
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

      <label>About Me:</label>
      <textarea name="about_me" id="about_me" rows="4" required></textarea>

      <button type="submit">Signup</button>
      <button type="reset">Clear All</button>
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
</body>
</html>
