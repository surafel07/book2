<?php
$conn = mysqli_connect('localhost', 'root', '', 'aman');
if(isset($_POST['submite']));
$name = $_POST['name'];
$fathername = $_POST['fathername'];
$email = $_POST['email'];
$password = $_POST['password'];


$filename = $_FILES['image']['name'];
$tmp = $_FILES['image']['tmp_name'];
$folder = "image/".$filename;
move_uploaded_file($tmp, $folder);
$stmt ="INSERT INTO student(name, fathername, email, password, image) VALUES('$name', '$fathername', '$email', '$password', '$filename')";
mysqli_query($conn, $stmt);

echo '<script>window.location.href="user.php"</script>'
?>