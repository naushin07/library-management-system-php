<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header("Location: index.html");
    exit();
}

$conn = new mysqli("localhost", "root", "", "library");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$student_id = $_SESSION['user_id']; // Assuming 'user_id' stores the student's ID

// Fetch issued books for the logged-in student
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
        ab.price AS book_price
    FROM
        book_issue bi
    JOIN
        add_book ab ON bi.book_id = ab.id
    WHERE
        bi.student_id = '$student_id'
    ORDER BY
        bi.issue_date DESC;
";
$issued_books_result = $conn->query($issued_books_query);

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Student Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">


    <style>


  * {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
  }

  body {
    background: url('6.jpg') no-repeat center center fixed;
    background-size: cover;
    font-family: 'Poppins', sans-serif;
    display: flex;
    flex-direction: column;
    align-items: center;
    padding-top: 50px;
    min-height: 100vh;
    position: relative;
    z-index: 1;
  }

  .body::before {
    content: '';
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    backdrop-filter: blur(5px);
    z-index: -1;
  }

  .header img {
    height: 140px;
    max-width: 100%;
    object-fit: contain;
  }

  .login-container {
    background: rgba(255, 255, 255, 0.8);
    padding: 50px 40px;
    border-radius: 20px;
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.2);
    width: 540px;
    max-width: 95%;
    z-index: 2;
    position: relative;
    backdrop-filter: blur(5px);
  }

    /* HEADER CSS */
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
      font-size: 16px;
      font-weight: bold;
    }

    .profile-pic {
      width: 100px;
      height: 50px;
      border-radius: 50%;
      object-fit: cover;
    }

    /* WELCOME MESSAGE STYLING */
    .welcome-message {
      margin-top: 160px; /* Adjusted to make space for the fixed header */
      text-align: center;
      color: #2c3e50;
      font-size: 32px;
      font-weight: 600;
      animation: fadeIn 1.2s ease-in-out;
      text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
      margin-bottom: 30px; /* Space between welcome message and table */
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* Table Specific Styles (Copied from student_list.php and adapted) */
    .container {
        padding: 20px;
        max-width: 1200px;
        margin: 20px auto;
        background-color: rgba(255, 255, 255, 0.9); /* Slightly transparent background for the container */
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
     <img src="image\logo.png" alt="image">
   </div>

       <div class="right-section">
  <form action="logout.php" method="POST">
    <button type="submit" class="logout-btn">Logout</button>
  </form>

<a href="student_profile.php">
  <img src="image/icon2.png" alt="Profile" class="profile-pic" style="width:100px; height:100px; border-radius:50%; cursor:pointer;">
</a>


    </div>
  </div>
</div>
    <h1 class="welcome-message">
    Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>!

  </h1>

<div class="container">
    <h2>Your Issued Books</h2>

    <?php if ($issued_books_result && $issued_books_result->num_rows > 0): ?>
    <table class="issued-books-table">
        <thead>
            <tr>
                <th>Issue ID</th>
                <th>Book Name</th>
                <th>Author</th>
                <th>Category</th>
                <th>Issue Date</th>
                <th>Due Return Date</th>
                <th>Actual Return Date</th>
                <th>Status</th>
                <th>Penalty (₹)</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $issued_books_result->fetch_assoc()):
                $issue_date_obj = new DateTime($row['issue_date']);
                $return_date_obj = new DateTime($row['return_date']);
                $current_date_obj = new DateTime();
                $penalty = 0;
                $status_text = "Issued";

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
                }
            ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['issue_id']); ?></td>
                    <td><?php echo htmlspecialchars($row['book_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['book_author']); ?></td>
                    <td><?php echo htmlspecialchars($row['book_category']); ?></td>
                    <td><?php echo htmlspecialchars($row['issue_date']); ?></td>
                    <td><?php echo htmlspecialchars($row['return_date']); ?></td>
                    <td><?php echo $row['actual_return_date'] ? htmlspecialchars($row['actual_return_date']) : 'N/A'; ?></td>
                    <td class="<?php echo $row['is_returned'] ? 'returned-status' : ($status_text == 'Overdue' ? 'penalty-text' : ''); ?>">
                        <?php echo $status_text; ?>
                    </td>
                    <td><?php echo $penalty > 0 ? '<span class="penalty-text">' . htmlspecialchars($penalty) . '</span>' : '0'; ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p class="no-records">You have no books issued currently.</p>
    <?php endif; ?>
</div>


</body>
</html>