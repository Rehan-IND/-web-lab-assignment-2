<?php
// process.php - receives form data and displays it with formatting
$name = htmlspecialchars($_POST['name'] ?? '');
$email = htmlspecialchars($_POST['email'] ?? '');
$phone = htmlspecialchars($_POST['phone'] ?? '');
$usn = htmlspecialchars($_POST['usn'] ?? '');
$course = htmlspecialchars($_POST['course'] ?? '');
$semester = htmlspecialchars($_POST['semester'] ?? '');
$gender = htmlspecialchars($_POST['gender'] ?? '');
$address = htmlspecialchars($_POST['address'] ?? '');
?>
<!DOCTYPE html>
<html><head><title>Registration Successful</title><link rel="stylesheet" href="style.css"></head><body>
<div class="container"><h1 style="color:green">Registration Successful!</h1>
<table>
<tr><td><b>Name</b></td><td><?php echo $name; ?></td></tr>
<tr><td><b>Email</b></td><td><?php echo $email; ?></td></tr>
<tr><td><b>Phone</b></td><td><?php echo $phone; ?></td></tr>
<tr><td><b>USN</b></td><td><?php echo $usn; ?></td></tr>
<tr><td><b>Course</b></td><td><?php echo $course; ?></td></tr>
<tr><td><b>Semester</b></td><td><?php echo $semester; ?></td></tr>
<tr><td><b>Gender</b></td><td><?php echo $gender; ?></td></tr>
<tr><td><b>Address</b></td><td><?php echo $address; ?></td></tr>
</table>
<p><a href="index.html">Go Back</a></p></div></body></html>
