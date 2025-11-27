<?php
$conn = new mysqli("localhost", "root", "", "library");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$searchEscaped = $conn->real_escape_string($search);

if (!empty($search)) {
    // If searching, only show books matching search criteria
    $query = "SELECT ab.*, bi.book_id AS issued_book_id
              FROM add_book ab
              LEFT JOIN book_issue bi ON ab.id = bi.book_id AND bi.is_returned = FALSE
              WHERE ab.name LIKE '%$searchEscaped%' OR ab.category LIKE '%$searchEscaped%'";
} else {
    // Fetch all books, but only mark them as 'issued' if they are NOT returned
    $query = "SELECT ab.*, bi.book_id AS issued_book_id
              FROM add_book ab
              LEFT JOIN book_issue bi ON ab.id = bi.book_id AND bi.is_returned = FALSE";
}

$result = $conn->query($query);

// Fetch students for dropdown
$students = [];
$student_query = "SELECT id, name, standard FROM students";
$student_result = $conn->query($student_query);
if ($student_result && $student_result->num_rows > 0) {
    while ($row = $student_result->fetch_assoc()) {
        $students[] = $row;
    }
}

// Handle book issue form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['issue_book'])) {
    $book_id = $_POST['book_id'];
    $student_id = $_POST['student_id'];
    $issue_date = $_POST['issue_date'];
    $return_date = $_POST['return_date']; // This will now come from the autofilled field

    // Check if the book is already issued AND NOT returned
    $check_issue_query = "SELECT * FROM book_issue WHERE book_id = '$book_id' AND is_returned = FALSE";
    $check_issue_result = $conn->query($check_issue_query);
    if ($check_issue_result && $check_issue_result->num_rows > 0) {
        // Book is already issued and not returned, so cannot be issued again.
        echo "<script>alert('This book is currently issued and has not been returned yet!');</script>";
    } else {
        $insert_issue_query = "INSERT INTO book_issue (book_id, student_id, issue_date, return_date, is_returned) VALUES ('$book_id', '$student_id', '$issue_date', '$return_date', FALSE)";
        if ($conn->query($insert_issue_query) === TRUE) {
            echo "<script>alert('Book issued successfully!'); window.location.href='admin_index.php';</script>";
        } else {
            echo "<script>alert('Error issuing book: " . $conn->error . "');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Side</title>

  <style>
/* General Styles */
* {box-sizing: border-box;}

body {
  margin: 0;
  font-family: Arial, Helvetica, sans-serif;
  padding-top: 170px; /* Space for fixed header and topnav */
}

/* Header Styles */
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

/* Top Navigation Styles */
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

h1 {
  font-family: "Hatton", Tahoma, Geneva, Verdana, sans-serif;
  padding: 20px;
}

/* Book Card Styles */
.card-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center; /* Center cards horizontally */
    gap: 15px; /* Space between cards */
    padding: 20px;
}

.card {
  width: 200px;
  border: 1px solid #ccc;
  border-radius: 8px;
  padding: 10px;
  text-align: center;
  background-color: #fff;
  box-shadow: 0 0 10px rgba(0,0,0,0.1);
  cursor: pointer; /* Make cards clickable */
  transition: filter 0.3s ease-in-out; /* Smooth transition for blur effect */
}

.card.issued {
    filter: blur(2px) grayscale(70%); /* Blur and grayscale effect for currently issued books */
    pointer-events: none; /* Disable clicks on issued books */
    cursor: default;
}

.card img {
  width: 100%;
  height: 250px;
  object-fit: cover;
  border-radius: 5px;
  margin-bottom: 10px;
}
.card h3 {
    font-size: 1.1em;
    margin: 5px 0;
    color: #333;
}
.card p {
    font-size: 0.9em;
    color: #666;
    margin: 3px 0;
}
.card strong {
    color: #555;
}


/* Modal styles */
.modal {
  display: none; /* Hidden by default */
  position: fixed; /* Stay in place */
  z-index: 1001; /* Sit on top */
  left: 0;
  top: 0;
  width: 100%; /* Full width */
  height: 100%; /* Full height */
  overflow: auto; /* Enable scroll if needed */
  background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
  padding-top: 60px;
}

.modal-content {
  background-color: #fefefe;
  margin: 5% auto; /* 5% from the top and centered */
  padding: 20px;
  border: 1px solid #888;
  width: 90%; /* Could be more or less, depending on screen size */
  max-width: 800px;
  border-radius: 10px;
  display: flex;
  flex-wrap: wrap; /* Allows sections to wrap on smaller screens */
  gap: 20px;
  position: relative;
  box-shadow: 0 5px 15px rgba(0,0,0,0.3);
}

.close-button {
  color: #aaa;
  font-size: 28px;
  font-weight: bold;
  position: absolute;
  top: 10px;
  right: 20px;
  cursor: pointer;
}

.close-button:hover,
.close-button:focus {
  color: black;
  text-decoration: none;
  cursor: pointer;
}

.book-details-section {
  flex: 1;
  min-width: 250px; /* Minimum width for this section */
  text-align: center;
  padding-right: 10px; /* Space from the right form */
}

.book-details-section img {
  max-width: 100%;
  height: auto;
  border-radius: 8px;
  box-shadow: 0 2px 5px rgba(0,0,0,0.2);
}

.book-details-section p {
  margin: 5px 0;
  font-size: 1.0em;
  color: #444;
}
.book-details-section h3 {
    font-size: 1.5em;
    margin-top: 10px;
    margin-bottom: 5px;
    color: #222;
}


.issue-form-section {
  flex: 2;
  min-width: 300px; /* Minimum width for the form section */
  padding: 10px;
  border-left: 1px solid #eee;
}

.issue-form-section h3 {
  margin-top: 0;
  color: #333;
}

.issue-form-section label {
  display: block;
  margin-bottom: 5px;
  font-weight: bold;
  color: #555;
}

.issue-form-section select,
.issue-form-section input[type="text"],
.issue-form-section input[type="date"] {
  width: calc(100% - 22px); /* Adjusting for padding and border */
  padding: 10px;
  margin-bottom: 15px;
  border: 1px solid #ccc;
  border-radius: 5px;
  font-size: 16px;
  transition: border-color 0.3s ease;
}
.issue-form-section select:focus,
.issue-form-section input[type="text"]:focus,
.issue-form-section input[type="date"]:focus {
    border-color: #4CAF50;
    outline: none;
}


.issue-form-section button {
  padding: 10px 20px;
  background-color: #4CAF50;
  color: white;
  border: none;
  border-radius: 5px;
  cursor: pointer;
  font-size: 16px;
  margin-right: 10px;
  transition: background-color 0.3s ease, transform 0.2s ease;
}

.issue-form-section button[type="submit"]:hover {
  background-color: #45a049;
  transform: translateY(-2px);
}
.issue-form-section .cancel-button {
    background-color: #f44336;
}
.issue-form-section .cancel-button:hover {
    background-color: #da190b;
    transform: translateY(-2px);
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .modal-content {
        flex-direction: column;
        width: 95%;
        margin: 10% auto;
    }
    .book-details-section {
        padding-right: 0;
        border-right: none;
        padding-bottom: 20px;
        border-bottom: 1px solid #eee;
    }
    .issue-form-section {
        border-left: none;
        padding-left: 0;
    }
    .topnav {
        flex-wrap: wrap;
        height: auto;
        padding: 10px 20px;
        justify-content: center;
    }
    .topnav a, .search-container {
        width: 100%;
        text-align: center;
        padding: 5px 0;
    }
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
  <a href="add_category.html">Add category</a>
  <a href="add_publication.html">Add Publication</a>
  <a href="add_book.php">Add Book</a>
  <a href="add_student.html">Add Student</a>
  <a href="student_list.php">Issued Books List</a> <!-- Updated link to new PHP file -->

  <div class="search-container">
    <form method="GET" action="admin_index.php">
      <input type="text" placeholder="Search by Name or Category" autocomplete="off" name="search" value="<?= htmlspecialchars($search) ?>">
      <button type="submit"><i class="fa fa-search"></i></button>
    </form>
  </div>
</div>

<br><br>

<div class="card-container">
<?php if ($result && $result->num_rows > 0): ?>
  <?php while ($row = $result->fetch_assoc()):
    // A book is considered 'issued' if there's an entry in book_issue AND is_returned is FALSE
    $is_currently_issued = !empty($row['issued_book_id']);
  ?>
    <div class="card <?php echo $is_currently_issued ? 'issued' : ''; ?>"
         data-id="<?php echo htmlspecialchars($row['id']); ?>"
         data-name="<?php echo htmlspecialchars($row['name']); ?>"
         data-author="<?php echo htmlspecialchars($row['author']); ?>"
         data-price="<?php echo htmlspecialchars($row['price']); ?>"
         data-category="<?php echo htmlspecialchars($row['category']); ?>"
         data-image="<?php echo htmlspecialchars($row['image']); ?>">
      <img src="<?php echo $row['image']; ?>" alt="Book Image">
      <h3><?php echo htmlspecialchars($row['name']); ?></h3>
      <p><?php echo htmlspecialchars($row['author']); ?></p>
      <p><strong>Category:</strong> <?php echo htmlspecialchars($row['category']); ?></p>
      <p><strong>Price:</strong> ₹<?php echo htmlspecialchars($row['price']); ?></p>
    </div>
  <?php endwhile; ?>
<?php else: ?>
  <p style="margin-left:20px;">No books found.</p>
<?php endif; ?>
</div>

<!-- The Modal -->
<div id="bookDetailsModal" class="modal">
  <!-- Modal content -->
  <div class="modal-content">
    <span class="close-button">&times;</span>
    <div class="book-details-section">
      <img id="modalBookImage" src="" alt="Book Image">
      <h3 id="modalBookName"></h3>
      <p><strong>Author:</strong> <span id="modalBookAuthor"></span></p>
      <p><strong>Category:</strong> <span id="modalBookCategory"></span></p>
      <p><strong>Price:</strong> ₹<span id="modalBookPrice"></span></p>
    </div>
    <div class="issue-form-section">
      <h3>Issue Book</h3>
      <form action="admin_index.php" method="POST">
        <input type="hidden" name="book_id" id="modalBookId">

        <label for="student_dropdown">Select Student:</label>
        <select name="student_id" id="student_dropdown" required>
          <option value="">Select a student</option>
          <?php foreach ($students as $student): ?>
            <option value="<?php echo htmlspecialchars($student['id']); ?>" data-standard="<?php echo htmlspecialchars($student['standard']); ?>">
              <?php echo htmlspecialchars($student['name']); ?>
            </option>
          <?php endforeach; ?>
        </select>

        <label for="student_standard">Standard:</label>
        <input type="text" id="student_standard" name="student_standard" readonly>

        <label for="issue_date">Issue Date:</label>
        <input type="date" id="issue_date" name="issue_date" value="<?php echo date('Y-m-d'); ?>" required readonly>

        <label for="return_date">Return Date (Expected):</label>
        <input type="date" id="return_date" name="return_date" required>

        <button type="submit" name="issue_book">Issue</button>
        <button type="button" class="cancel-button">Cancel</button>
      </form>
    </div>
  </div>
</div>

<script>
// Get the modal
var modal = document.getElementById("bookDetailsModal");

// Get the <span> element that closes the modal
var span = document.getElementsByClassName("close-button")[0];
var cancelButton = document.querySelector(".cancel-button");

// Get all book cards
var cards = document.querySelectorAll(".card");

// Get student dropdown and standard input
var studentDropdown = document.getElementById("student_dropdown");
var studentStandardInput = document.getElementById("student_standard");
var issueDateInput = document.getElementById("issue_date"); // Get the issue date input
var returnDateInput = document.getElementById("return_date"); // Get the return date input

// Function to calculate and set return date
function setReturnDate() {
    var issueDate = new Date(issueDateInput.value);
    if (!isNaN(issueDate.getTime())) { // Check if issueDate is a valid date
        issueDate.setDate(issueDate.getDate() + 15); // Add 15 days
        // Format date to YYYY-MM-DD
        var year = issueDate.getFullYear();
        var month = (issueDate.getMonth() + 1).toString().padStart(2, '0');
        var day = issueDate.getDate().toString().padStart(2, '0');
        returnDateInput.value = `${year}-${month}-${day}`;
    }
}

// When the user clicks on a card, open the modal and populate details
cards.forEach(function(card) {
  card.addEventListener("click", function() {
    if (card.classList.contains('issued')) {
        return; // Do nothing if the book is already issued
    }
    document.getElementById("modalBookId").value = this.dataset.id;
    document.getElementById("modalBookImage").src = this.dataset.image;
    document.getElementById("modalBookName").textContent = this.dataset.name;
    document.getElementById("modalBookAuthor").textContent = this.dataset.author;
    document.getElementById("modalBookCategory").textContent = this.dataset.category;
    document.getElementById("modalBookPrice").textContent = this.dataset.price;

    // Reset student dropdown and standard input
    studentDropdown.value = "";
    studentStandardInput.value = "";
    // Set issue date to current date and then calculate return date
    issueDateInput.value = "<?php echo date('Y-m-d'); ?>";
    setReturnDate(); // Autofill return date

    modal.style.display = "block";
  });
});

// When the user clicks on <span> (x) or cancel button, close the modal
span.onclick = function() {
  modal.style.display = "none";
}

cancelButton.onclick = function() {
  modal.style.display = "none";
}

// When the user clicks anywhere outside of the modal, close it
window.onclick = function(event) {
  if (event.target == modal) {
    modal.style.display = "none";
  }
}

// Autofill student standard based on selection
studentDropdown.addEventListener("change", function() {
  var selectedOption = this.options[this.selectedIndex];
  studentStandardInput.value = selectedOption.dataset.standard || '';
});

// Add event listener to issue date to recalculate return date if it changes (though it's readonly)
// This is more for robustness if the readonly attribute were ever removed
issueDateInput.addEventListener("change", setReturnDate);
</script>

</body>
</html>
