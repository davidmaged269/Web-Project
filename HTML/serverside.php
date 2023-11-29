<?php
// turn on error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// get all the values from the registration form 
// check if server method is post and data is set
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit']))
{
		$name = $_POST['name'];
		$dob = $_POST['dob'];
		$grade = $_POST['grade'];
		$num = $_POST['num'];
		$email = $_POST['email'];
		$comments = $_POST['comments'];
		$gender = $_POST['gender'];

		// check if the name field contains numbers or special characters
		if (!preg_match("/^[a-zA-Z ]*$/",$name))
		{
			echo "Only letters and white space allowed in the name field";
		}
		

		// check if the fields are empty
		if (empty($name) || empty($dob) || empty($grade) || empty($num) || empty($email) || empty($comments) || empty($gender))
		{
			echo "Please fill out all the fields";
		}
		else
		{
			echo "Thank you for registering!<br>";
		}

		# make connection to the database
		$servername = "localhost";
		$username = "root";
		$password = "";
		$dbname = "sql_database";
		$conn = new mysqli($servername, $username, $password, $dbname);

		# check connection
		if ($conn->connect_error) {
			die("Connection failed: " . $conn->connect_error);
		}

		# insert data into the database table TT284 TMA registration
		$sql = "INSERT INTO `TT284 TMA registration` (name, gender, dob, grade, num, comments, email) VALUES ('$name', '$gender', '$dob', '$grade', '$num', '$comments', '$email')";

		# check if the data was inserted successfully
		if ($conn->query($sql) === TRUE) {
			echo "New record created successfully";
		} else {
			echo "Error: " . $sql . "<br>" .$conn->error;
		}
}



# check if server method is post and data is set
if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit2']))
{
	// get the message value from the contact us page 
	$message = $_POST['message'];

	// check if the field is empty
	if (empty($message))
	{
		echo "Please fill out the message field";
	}
	else
	{
		echo "Thank you for your message!<br>";
	}

	# make connection to the database
	$servername = "localhost";
	$username = "root";
	$password = "";
	$dbname = "sql_database";
	$conn = new mysqli($servername, $username, $password, $dbname);
	
	# check connection
	if ($conn->connect_error) {
		die("Connection failed: " . $conn->connect_error);
	}

	# insert message into the database
	$sql = "INSERT INTO `TT284 TMA messages` (message) VALUES ('$message')";

	# check if the data was inserted successfully
	if ($conn->query($sql) === TRUE) {
		echo "New record created successfully";
	} else {
		echo "Error: " . $sql . "<br>" .$conn->error;
	}
}

?>
