<?php

// get all the values from the registration form 
$name = $_POST['name'];
$dob = $_POST['dob'];
$grade = $_POST['grade'];
$num = $_POST['num'];
$email = $_POST['email'];
$comments = $_POST['comments'];
$gender = $_POST['gender'];

// get the message value from the contact us page 
$message = $_POST['message'];


// create a database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sql_database";
$conn = new mysqli($servername, $username, $password, $dbname);

// check connection
if ($conn->connect_error) {
	die("Connection failed: " . $conn->connect_error);
}

// insert data into the database
$sql = "INSERT INTO persons (student_name, gender, dob, grade, num, comments, email)
VALUES ('$name', '$gender', '$dob', '$grade', '$num', '$comments', '$email')";

// check if the data was inserted successfully
if ($conn->query($sql) === TRUE) {
	echo "New record created successfully";
} else {
	echo "Error: " . $sql . "<br>" .$conn->error;
}


// insert message into the database
$sql = "INSERT INTO messages (message) VALUES ('$message')";

// check if the data was inserted successfully

if ($conn->query($sql) === TRUE) {
	echo "New record created successfully";
} else {
	echo "Error: " . $sql . "<br>" .$conn->error;
}

?>
