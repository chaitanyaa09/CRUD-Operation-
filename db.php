<?php
// Connect to the 'digitalearn_solution' database on port 3307
$con = mysqli_connect("127.0.0.1", "root", "", "digitalearn_solution", 3307);

// Check if connection failed
if(!$con) {
    die("Connection Error: " . mysqli_connect_error());
}
?>