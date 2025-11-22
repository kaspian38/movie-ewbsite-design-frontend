<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "contactData";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// sql to create table
$sql = "CREATE TABLE contactForm (
id INT(10) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
first_name VARCHAR(100) NOT NULL,
last_name VARCHAR(100) NOT NULL,
email VARCHAR(100) NOT NULL,
phone INT(15) NOT NULL,
subject VARCHAR(100),
message VARCHAR(1000) NOT NULL
)";

if ($conn->query($sql) === TRUE) {
  echo "Table contactForm created successfully";
} else {
  echo "Error creating table: " . $conn->error;
}

$conn->close();
?>