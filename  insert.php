<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "college_db";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$firstname = $_POST['firstname'];
$lastname  = $_POST['lastname'];
$dob       = $_POST['dob'];
$telephone = $_POST['telephone'];
$email     = $_POST['email'];

$sql = "INSERT INTO trainees (firstname, lastname, dob, telephone, email) 
        VALUES ('$firstname', '$lastname', '$dob', '$telephone', '$email')";

if (mysqli_query($conn, $sql)) {
    echo "New record created successfully";
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}

mysqli_close($conn);
?>