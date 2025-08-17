<?php

$conn = mysqli_connect("localhost", "root", "", "act4");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    
echo "Login successful! Welcome, ";
    
} else {
    echo "Invalid username or password.";
}
mysqli_close($conn);
?>
