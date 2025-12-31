<?php
include "db.php";
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM students WHERE id=$id");
$data = $result->fetch_assoc();
if (isset($_POST['update'])) {
 $stmt = $conn->prepare("UPDATE students SET name=?, email=?, course=?
WHERE id=?");
 $stmt->bind_param("sssi", $_POST['name'], $_POST['email'],
$_POST['course'], $id);
 $stmt->execute();
 header("Location: index.php");
}
?>
<form method="post">
 Name: <input type="text" name="name" value="<?= $data['name'] ?>"><br>
 Email: <input type="email" name="email" value="<?= $data['email']
?>"><br>
 Course: <input type="text" name="course" value="<?= $data['course']
?>"><br>
 <button name="update">Update</button>
</form>