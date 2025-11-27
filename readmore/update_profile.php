<?php
session_start();
include("config.php");

if (!isset($_SESSION['student_email'])) {
    echo "<h3>Please login first. <a href='login.html'>Login</a></h3>";
    exit();
}

$email = $_SESSION['student_email'];

// On form submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $standard = trim($_POST['standard']);
   
    $mobile = trim($_POST['phone']);
    $password = trim($_POST['password']); // plain password (optional: hash it)

    $sql = "UPDATE students SET name=?, standard=?, phone=?, password=? WHERE email=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $name, $standard, $mobile, $password, $email);

    if ($stmt->execute()) {
        echo "<script>alert('Profile updated successfully!'); window.location.href='student_profile.php';</script>";
        exit();
    } else {
        echo "<script>alert('Error updating profile.');</script>";
    }
}

// Fetch current details
$sql = "SELECT name, standard,phone, email, password FROM students WHERE email=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows === 1) {
    $row = $result->fetch_assoc();
} else {
    echo "<h3>Student not found.</h3>";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Profile</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #e9ecef;
            padding: 40px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            background: #ffffff;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
        }

        h2 {
            margin-bottom: 25px;
            font-size: 24px;
            text-align: center;
            color: #333;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        label {
            font-weight: 600;
            margin-bottom: 5px;
            color: #555;
        }

        input[type="text"],
        input[type="password"],
        select {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
            background-color: #f8f9fa;
            width: 100%;
            font-size: 15px;
        }

        .btn {
            margin-top: 10px;
            padding: 12px;
            background-color: #007bff;
            color: white;
            border: none;
            font-size: 16px;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.3s ease;
            width: 100%;
        }

        .btn:hover {
            background-color: #0056b3;
        }

        /* Reuse .btn style, just override background */
        .btn.back {
            background-color: #6c757d;
        }

        .btn.back:hover {
            background-color: #5a6268;
        }

        @media (max-width: 500px) {
            .container {
                padding: 20px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit My Profile</h2>
    <form method="POST">
        <label>Name:</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($row['name']); ?>" required>

        <label>Standard:</label>
        <input type="text" name="standard" value="<?php echo htmlspecialchars($row['standard']); ?>" required>

        
        <label>Phone:</label>
        <input type="text" name="phone" value="<?php echo htmlspecialchars($row['phone']); ?>" required>

        <label>Email:</label>
        <input type="text" value="<?php echo htmlspecialchars($row['email']); ?>" readonly>

        <label>Password:</label>
        <input type="password" name="password" value="<?php echo htmlspecialchars($row['password']); ?>" required>

        <button type="submit" class="btn">Save Changes</button>
        <button type="button" class="btn back" onclick="window.location.href='student_profile.php'">Back to profile</button>
    </form>
</div>

</body>
</html>