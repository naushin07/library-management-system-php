<?php
session_start();
include("config.php");

if (!isset($_SESSION['student_email'])) {
    echo "<h3>Please login first. <a href='login.html'>Login</a></h3>";
    exit();
}

$email = $_SESSION['student_email'];
$sql = "SELECT name, standard, gender, phone, email, password FROM students WHERE email=?";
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
    <title>Student Profile</title>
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

        .container h2 {
            margin-bottom: 25px;
            font-size: 24px;
            color: #333;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        label {
            text-align: left;
            font-weight: 600;
            margin-bottom: 5px;
            color: #555;
        }

        input[type="text"] {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
            background-color: #f8f9fa;
            width: 100%;
            font-size: 15px;
        }

        .button-group {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-top: 20px;
        }

        button {
            padding: 12px;
            font-size: 16px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn1 {
            background-color: #007bff;
            color: #fff;
        }

        .btn3 {
            background-color: #6c757d;
            color: #fff;
        }

        button:hover {
            opacity: 0.9;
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
    <h2>My Profile</h2>
    <form>
        <div>
            <label>Name:</label>
            <input type="text" value="<?php echo htmlspecialchars($row['name']); ?>" readonly>
        </div>
        <div>
            <label>Standard:</label>
            <input type="text" value="<?php echo htmlspecialchars($row['standard']); ?>" readonly>
        </div>
        <div>
            <label>Gender:</label>
            <input type="text" value="<?php echo htmlspecialchars($row['gender']); ?>" readonly>
        </div>
        <div>
            <label>Phone:</label>
            <input type="text" value="<?php echo htmlspecialchars($row['phone']); ?>" readonly>
        </div>
        <div>
            <label>Email:</label><input type="text" value="<?php echo htmlspecialchars($row['email']); ?>" readonly>
        </div>
        <div>
            <label>Password:</label>
            <input type="text" value="<?php echo htmlspecialchars($row['password']); ?>" readonly>
        </div>
    </form>

    <div class="button-group">
        <button class="btn1" onclick="window.location.href='update_profile.php'">Update Details</button>
        <button class="btn3" onclick="window.location.href='user_index.php'">Back to Home</button>
    </div>
</div>

</body>
</html>