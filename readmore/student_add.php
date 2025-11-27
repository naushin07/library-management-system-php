<?php
include ("config.php");
// Get form data
$name = $_POST['name'];
$standard = $_POST['standard'];
$gender = $_POST['gender'];
$mobile = $_POST['phone'];
$email = $_POST['email'];
$password = $_POST['password'];

// Insert query
$sql = "INSERT INTO students (name, standard, gender, phone, email, password)
VALUES ('$name', '$standard', '$gender', '$mobile', '$email', '$password')";

if ($conn->query($sql) === TRUE) {
    header("Location: admin_index.php");
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Library Student Registration</title>
  <link rel="stylesheet" href="add.css">
</head>

<body>
  <div class="login-container">
    <h2>Student Registration</h2>
    <form action="student_add.php" method="POST"  autocomplete="off">
      <div class="form-row">
        <label for="name">Full Name:</label>
        <input type="text" name="name" id="name" placeholder="student name" required>
      </div>

      <div class="form-row">
        <label for="standard">Standard:</label>
        <input type="text" name="standard" id="standard" placeholder="student standard" required>
      </div>

      <div class="form-row">
        <label for="gender">Gender:</label>
        <select name="gender" id="gender" required>
          <option value="">--Select--</option>
          <option value="Male">Male</option>
          <option value="Female">Female</option>
          <option value="Other">Other</option>
        </select>
      </div>

      <div class="form-row">
        <label for="mobile">Mobile No:</label>
        <input type="text" name="mobile" id="mobile" placeholder="student mobile" required>
      </div>

      <div class="form-row">
        <label for="email">Email:</label>
        <input type="email" name="email" id="email" placeholder="student emial" required>
      </div>

      <div class="form-row">
        <label for="password">Password:</label>
        <input type="password" name="password" id="password" placeholder="create password" required>
      </div>
      

      <button type="submit">Register</button>
      <br><br>
      
    </form>
     <form action="admin_index.php">
    <button type="submit"> back to home</button>
  </form>
  </div>
</body>

</html>
