<?php
include "db.php";
if (isset($_POST['submit'])) {
 $stmt = $conn->prepare("INSERT INTO students (name, email, course)
VALUES (?, ?, ?)");
 $stmt->bind_param("sss", $_POST['name'], $_POST['email'],
$_POST['course']);
 $stmt->execute();
 header("Location: index.php");
 }
?>
<form method="post">
 Name: <input type="text" name="name"><br>
 Email: <input type="email" name="email"><br>
 Course: <input type="text" name="course"><br>
 <button name="submit">Add</button>
</form>