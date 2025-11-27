<?php
$conn = new mysqli("localhost", "root", "", "library");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle book return
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['return_book'])) {
    $issue_id = $_POST['issue_id'];
    $actual_return_date = date('Y-m-d'); // Current date as actual return date

    $update_query = "UPDATE book_issue SET is_returned = TRUE, actual_return_date = '$actual_return_date' WHERE id = '$issue_id'";
    if ($conn->query($update_query) === TRUE) {
        // Redirect to admin_index.php after successful return
        echo "<script>alert('Book returned successfully!'); window.location.href='admin_index.php';</script>";
    } else {
        echo "<script>alert('Error returning book: " . $conn->error . "');</script>";
    }
}

// Fetch all issued books with their details
$issued_books_query = "
    SELECT
        bi.id AS issue_id,
        bi.issue_date,
        bi.return_date,
        bi.is_returned,
        bi.actual_return_date,
        ab.name AS book_name,
        ab.author AS book_author,
        ab.category AS book_category,
        ab.price AS book_price,
        st.name AS student_name,
        st.standard AS student_standard
    FROM
        book_issue bi
    JOIN
        add_book ab ON bi.book_id = ab.id
    JOIN
        students st ON bi.student_id = st.id
    ORDER BY
        bi.issue_date DESC;
";
$issued_books_result = $conn->query($issued_books_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Issued Books List</title>

  <style>
/* General Styles */
* {box-sizing: border-box;}

body {
  margin: 0;
  font-family: Arial, Helvetica, sans-serif;
  padding-top: 170px; /* Space for fixed header and topnav */
  background-color: #f4f4f4;
}

/* Header Styles (Copied from admin_index.php for consistency) */
.header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 1px;
  background-color: #f8f8f8;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
  position: fixed;
  top: 0;
  width: 100%;
  z-index: 1000;
  height: 120px;
}

.logo img {
  height: 100px;
  margin-left: 20px;
}

.right-section {
  display: flex;
  align-items: center;
  gap: 40px;
  margin-right: 20px;
}

.logout-btn {
  display: inline-block;
  padding: 20px 40px;
  background-color: #ff4d4d;
  color: white;
  border: none;
  border-radius: 10px;
  cursor: pointer;
  transition: background-color 0.3s ease;
}

.logout-btn:hover {
  background-color: #e60000;
}

/* Top Navigation Styles (Copied from admin_index.php for consistency) */
.topnav {
  position: fixed;
  top: 120px;
  width: 100%;
  background-color: #e9e9e9;
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0 20px;
  height: 50px;
  z-index: 999;
}

.topnav a {
  color: black;
  text-decoration: none;
  padding: 14px 16px;
  font-size: 17px;
  transition: background-color 0.3s ease;
}

.topnav a:hover {
  background-color: #ddd;
  color: black;
}

.search-container {
  display: flex;
  align-items: center;
}

.topnav input[type="text"] {
  padding: 6px;
  font-size: 17px;
  border: none;
  border-radius: 5px;
}

.topnav .search-container button {
  padding: 6px 10px;
  background: #ddd;
  font-size: 17px;
  border: none;
  cursor: pointer;
  border-radius: 5px;
  margin-left: 5px;
  transition: background-color 0.3s ease;
}

.topnav .search-container button:hover {
  background: #ccc;
}

/* Table Specific Styles */
.container {
    padding: 20px;
    max-width: 1200px;
    margin: 20px auto;
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}

h2 {
    text-align: center;
    color: #333;
    margin-bottom: 20px;
}

.issued-books-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

.issued-books-table th,
.issued-books-table td {
    border: 1px solid #ddd;
    padding: 10px;
    text-align: left;
    vertical-align: middle;
}

.issued-books-table th {
    background-color: #4CAF50;
    color: white;
    font-weight: bold;
}

.issued-books-table tr:nth-child(even) {
    background-color: #f2f2f2;
}

.issued-books-table tr:hover {
    background-color: #ddd;
}

.return-button {
    background-color: #007bff;
    color: white;
    border: none;
    padding: 8px 12px;
    border-radius: 5px;
    cursor: pointer;
    font-size: 14px;
    transition: background-color 0.3s ease;
}

.return-button:hover {
    background-color: #0056b3;
}

.returned-status {
    color: green;
    font-weight: bold;
}

.penalty-text {
    color: red;
    font-weight: bold;
}

.no-records {
    text-align: center;
    padding: 20px;
    font-size: 1.2em;
    color: #555;
}
  </style>
</head>
<body>

<div class="header">
  <div class="logo">
    <img src="image\logo.png" alt="Image">
  </div>
  <div class="right-section">
    <form action="logout.php" method="POST">
      <button type="submit" class="logout-btn">Logout</button>
    </form>
  </div>
</div>

<div class="topnav">
   <a href="admin_index.php">home</a>
  <a href="add_category.html">Add Category</a>
  <a href="add_publication.html">Add Publication</a>
  <a href="add_book.php">Add Book</a>
  <a href="add_student.html">Add Student</a>
  <a href="student_list.php">Issued Books List</a> <!-- Link remains the same -->

  <div class="search-container">
    <form method="GET" action="admin_index.php">
      <input type="text" placeholder="Search by Name or Category" name="search">
      <button type="submit"><i class="fa fa-search"></i></button>
    </form>
  </div>
</div>

<div class="container">
    <h2>Issued Books and Penalties</h2>

    <?php if ($issued_books_result && $issued_books_result->num_rows > 0): ?>
    <table class="issued-books-table">
        <thead>
            <tr>
                <th>Issue ID</th>
                <th>Book Name</th>
                <th>Student Name</th>
                <th>Student Standard</th>
                <th>Issue Date</th>
                <th>Due Return Date</th>
                <th>Actual Return Date</th>
                <th>Status</th>
                <th>Penalty (₹)</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $issued_books_result->fetch_assoc()):
                $issue_date_obj = new DateTime($row['issue_date']);
                $return_date_obj = new DateTime($row['return_date']);
                $current_date_obj = new DateTime();
                $penalty = 0;
                $status_text = "Issued";
                $action_button = '';

                if ($row['is_returned']) {
                    $status_text = "Returned";
                    // Calculate penalty only if actual return date is after due return date
                    if ($return_date_obj < new DateTime($row['actual_return_date'])) {
                        $interval = $return_date_obj->diff(new DateTime($row['actual_return_date']));
                        $days_late = $interval->days;
                        $penalty = $days_late * 10; // 10 rupees per day
                    }
                } else { // Not returned yet
                    if ($current_date_obj > $return_date_obj) {
                        $interval = $return_date_obj->diff($current_date_obj);
                        $days_late = $interval->days;
                        $penalty = $days_late * 10; // 10 rupees per day
                        $status_text = "Overdue";
                    }
                    $action_button = '<form action="student_list.php" method="POST" style="margin:0;">
                                        <input type="hidden" name="issue_id" value="' . htmlspecialchars($row['issue_id']) . '">
                                        <button type="submit" name="return_book" class="return-button">Return</button>
                                    </form>';
                }
            ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['issue_id']); ?></td>
                    <td><?php echo htmlspecialchars($row['book_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['student_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['student_standard']); ?></td>
                    <td><?php echo htmlspecialchars($row['issue_date']); ?></td>
                    <td><?php echo htmlspecialchars($row['return_date']); ?></td>
                    <td><?php echo $row['actual_return_date'] ? htmlspecialchars($row['actual_return_date']) : 'N/A'; ?></td>
                    <td class="<?php echo $row['is_returned'] ? 'returned-status' : ($status_text == 'Overdue' ? 'penalty-text' : ''); ?>">
                        <?php echo $status_text; ?>
                    </td>
                    <td><?php echo $penalty > 0 ? '<span class="penalty-text">' . htmlspecialchars($penalty) . '</span>' : '0'; ?></td>
                    <td><?php echo $action_button; ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p class="no-records">No books have been issued yet.</p>
    <?php endif; ?>
</div>

</body>
</html>
