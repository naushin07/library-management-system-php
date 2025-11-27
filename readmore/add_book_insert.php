<?php
$conn = new mysqli("localhost", "root", "", "library");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST["name"]);
    $author =  mysqli_real_escape_string($conn,$_POST["author"]);
    $price =  mysqli_real_escape_string($conn,$_POST["price"]);
    $category = mysqli_real_escape_string($conn, $_POST["category"]);
    $publication =  mysqli_real_escape_string($conn,$_POST["publication"]);
    $details =  mysqli_real_escape_string($conn,$_POST["details"]);

    // File handling
    $imageName = $_FILES["image"]["name"];
    $imageTmp = $_FILES["image"]["tmp_name"];

    // Check if it's not empty and is a string
    if (!empty($imageTmp) && is_string($imageTmp)) {
        $imagePath = "image/" . time() . "_" . basename($imageName);
        if (move_uploaded_file($imageTmp, $imagePath)) {

            // Insert data
            $stmt = $conn->prepare("INSERT INTO add_book (name, author, price, category, publication, details, image) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssdssss", $name, $author, $price, $category, $publication, $details, $imagePath);

            if ($stmt->execute()) {
               header("Location: admin_index.php");} 
               else {
                echo "DB Error: " . $stmt->error;
            }

            $stmt->close();
        } else {
            echo "File upload failed.";
        }
    } else {
        echo "Invalid file input.";
    }
}
$conn->close();
?>
