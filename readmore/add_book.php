<?php
// Database connection
$conn = mysqli_connect("localhost", "root", "", "library");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Fetch publication and category from database
$publications = [];
$categories = [];

$pub_result = mysqli_query($conn, "SELECT DISTINCT publication FROM add_publication");
if ($pub_result) {
    while ($row = mysqli_fetch_assoc($pub_result)) {
        $publications[] = $row['publication'];
    }
}

$cat_result = mysqli_query($conn, "SELECT DISTINCT category FROM add_category");
if ($cat_result) {
    while ($row = mysqli_fetch_assoc($cat_result)) {
        $categories[] = $row['category'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Add Book</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f4f7f9;
      margin: 0;
      padding: 0;
    }

    .login-container {
      max-width: 500px;
      margin: 50px auto;
      padding: 30px;
      background-color: #ffffff;
      border-radius: 12px;
      box-shadow: 0 6px 18px rgba(0, 0, 0, 0.1);
    }

    h2 {
      text-align: center;
      color: #212529;
      font-size: 24px;
      font-weight: 700;
      margin-bottom: 25px;
      padding-bottom: 10px;
      border-bottom: 2px solid #007bff;
    }

    .form-row {
      margin-bottom: 18px;
    }

    label {
      display: block;
      font-weight: bold;
      margin-bottom: 6px;
      color: #555;
    }

    input[type="text"],
    input[type="number"],
    input[type="file"],
    select {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
      transition: border-color 0.3s;
    }

    input[type="text"]:focus,
    input[type="number"]:focus,
    select:focus {
      border-color: #007bff;
      outline: none;
    }

    button[type="submit"] {
      width: 100%;
      padding: 12px;
      background-color: #007bff;
      color: white;
      font-weight: bold;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    button[type="submit"]:hover {
      background-color: #0056b3;
    }

    form + form {
      margin-top: 10px;
    }

    form[action="admin_index.php"] button {
      background-color: #6c757d;
    }

    form[action="admin_index.php"] button:hover {
      background-color: #5a6268;
    }
  </style>
</head>
<body>
  <div class="login-container">
    <h2>📚 Add Book</h2>

    <form action="add_book_insert.php" method="POST" enctype="multipart/form-data" autocomplete="off">
      <div class="form-row">
        <label>Book Name:</label>
        <input type="text" name="name" placeholder="book name" required />
      </div>

      <div class="form-row">
        <label>Author Name:</label>
        <input type="text" name="author" placeholder="author name" required />
      </div>

      <div class="form-row">
        <label>Price:</label>
        <input type="number" name="price" placeholder="book price" required />
      </div>

      <div class="form-row">
        <label>Publication:</label>
        <select name="publication" required>
          <option value="">--Select--</option>
          <?php foreach ($publications as $pub): ?>
            <option value="<?= htmlspecialchars($pub) ?>"><?= htmlspecialchars($pub) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-row">
        <label>Category:</label>
        <select name="category" required>
          <option value="">--Select--</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?= htmlspecialchars($cat) ?>"><?= htmlspecialchars($cat) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-row">
        <label>Details:</label>
        <input type="text" name="details" placeholder="book details" required />
      </div>

      <div class="form-row">
        <label>Book Image:</label>
        <input type="file" name="image" accept="image/*" required />
      </div>

      <button type="submit">Add Book</button>
    </form><br>

    <form action="admin_index.php">
      <button type="submit">Back to Home</button>
    </form>
  </div>
</body>
</html>
