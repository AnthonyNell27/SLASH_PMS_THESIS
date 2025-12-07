<?php
session_start();

$errmsg_arr = array();
$errflag = false;

include('db.php');
$user = $_POST['user'];
$pass = $_POST['pass'];

$query = mysqli_query($conn, "SELECT * FROM users NATURAL JOIN employee WHERE username='$user' AND password='$pass' AND io='1'");
$count = mysqli_num_rows($query);

if ($count > 0) {
    $row = mysqli_fetch_assoc($query); // Retrieve the user's information
    session_regenerate_id(true); // Regenerate session ID for security

    // Store user details in session variables
    $_SESSION['user_id'] = $row['uid'];          // Set user_id for logging purposes
    $_SESSION['ID'] = $row['eid'];               // Employee ID
    $_SESSION['UID'] = $row['uid'];              // User ID (for compatibility)
    $_SESSION['TYPE'] = $row['user_type'];       // User type
    $_SESSION['NAME'] = $row['firstname'] . ' ' . $row['lastname']; // Full name

    echo "true"; // Signal successful login
} else {
    // Handle incorrect login here if needed
    echo "false"; // Signal failed login
}
?>
