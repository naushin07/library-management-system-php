<?php

include ("config.php");
// Get form data
$category = $_POST['category'];

// Insert query
$sql = "INSERT INTO add_category (category)
VALUES ('$category')";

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
  <title>add category</title>
  <link rel="stylesheet" href="add.css">
</head>

<body>
  <div class="login-container">
    <h2>add new category</h2>
    <form action="category.php" method="POST"  autocomplete="off">
      <div class="form-row">
        <label for="category">new category :</label>
        <input type="text" name="category" id="category" placeholder="add new category" required>
      </div>

           <button type="submit">add</button>
      <br><br>
      
    </form>
     <form action="admin_index.php">
    <button type="submit"> back to home</button>
  </form>
  </div>
</body>

</html>

