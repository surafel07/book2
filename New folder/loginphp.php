<?php
session_start();
$conn = mysqli_connect('localhost', 'root', '', 'aman');
if(isset($_POST['submite']))
$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM student WHERE 
email = '$email' AND password ='$password'";
$result = mysqli_query($conn,$sql);


if (mysqli_num_rows($result)>0){
    $row = mysqli_fetch_assoc($result);
    $_SESSION['student'] = $email;
    echo '<script> window.location.href="user.php"</script>';
     echo '<script>window.alert("login succsessfully!")</script>';
}else{
    echo '<script>window.alert("Invalid email or password!")</script>';

}
?>