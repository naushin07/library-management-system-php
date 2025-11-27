
<?php

include ("config.php");

// Get form data
$publication = $_POST['publication'];

// Insert query
$sql = "INSERT INTO add_publication (publication)
VALUES ('$publication')";

if ($conn->query($sql) === TRUE) {
    header("Location: admin_index.php");
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
