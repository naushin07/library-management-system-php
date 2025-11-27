<?php
session_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "library"); // Update if needed

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['role'])) {
        $role = $_POST['role'];

        if ($role === 'student') {
            $email = $_POST['email'] ?? ''; // Use null coalescing for safety
            $password = $_POST['password'] ?? '';

            // Validate input for student
            if (!empty($email) && !empty($password)) {
                // Modified SELECT query to fetch 'id' and 'name'
                $stmt = $conn->prepare("SELECT id, name FROM students WHERE email = ? AND password = ?");
                $stmt->bind_param("ss", $email, $password);
                $stmt->execute();
                $stmt->store_result();

                if ($stmt->num_rows === 1) {
                    // Bind result to variables, including 'id'
                    $stmt->bind_result($id, $name);
                    $stmt->fetch();

                    $_SESSION['role'] = 'student';
                    $_SESSION['user_id'] = $id;          // <<< IMPORTANT: Set user_id here
                    $_SESSION['name'] = $name;
                    $_SESSION['student_email'] = $email;
                    header("Location: user_index.php");
                    exit();
                } else {
                    echo "<script>alert('Invalid credentials');window.history.back();</script>";
                }
            } else {
                echo "<script>alert('Please enter both email and password'); window.history.back();</script>";
            }
            $stmt->close();

        } elseif ($role === 'librarian') {
            $name = $_POST['name'] ?? ''; // Use null coalescing for safety
            $password = $_POST['password'] ?? '';

            if (!empty($name) && !empty($password)) { // Basic validation for librarian
                $stmt = $conn->prepare("SELECT id, name FROM librarians WHERE name = ? AND password = ?"); // Fetch librarian ID if needed later
                $stmt->bind_param("ss", $name, $password);
                $stmt->execute();
                $stmt->store_result();

                if ($stmt->num_rows === 1) {
                    $stmt->bind_result($libId, $libName); // Bind librarian ID
                    $stmt->fetch();
                    $_SESSION['role'] = 'librarian';
                    $_SESSION['user_id'] = $libId; // Store librarian ID
                    $_SESSION['name'] = $libName;
                    header("Location: admin_index.php"); // Adjust this if needed
                    exit();
                } else {
                    echo "<script>alert('Invalid credentials');window.history.back();</script>";
                }
            } else {
                echo "<script>alert('Please enter both name and password'); window.history.back();</script>";
            }
            $stmt->close();

        } else {
            echo "Unknown role selected.";
        }
    } else {
        // --- Logic from login.php (if no 'role' is provided, assume student login) ---
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        // Validate input
        if (!empty($email) && !empty($password)) {
            // Prepare and execute query to get id and name
            $sql = "SELECT id, name FROM students WHERE email = ? AND password = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ss", $email, $password);
            $stmt->execute();
            $result = $stmt->get_result();

            // If match found
            if ($result && $result->num_rows === 1) {
                $studentData = $result->fetch_assoc(); // Fetch the row as an associative array
                
                $_SESSION['role'] = 'student'; // Set role to student
                $_SESSION['user_id'] = $studentData['id'];   // <<< IMPORTANT: Store student ID
                $_SESSION['name'] = $studentData['name'];     // Store student's name
                $_SESSION['student_email'] = $email;         // Store email in session
                
                header("Location: user_index.php");  // Redirect to student home
                exit();
            } else {
                echo "<script>alert('Invalid email or password'); window.location.href='login.html';</script>";
                exit();
            }
        } else {
            echo "<script>alert('Please enter both email and password'); window.location.href='login.html';</script>";
            exit();
        }
    }
}

$conn->close();
?>