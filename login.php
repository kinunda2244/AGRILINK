<?php
session_start();
include 'db.php';

if(isset($_POST['login'])){

$phone=$_POST['phone'];
$password=$_POST['password'];

$result=mysqli_query($conn,
"SELECT * FROM users WHERE phone='$phone'"
);

$user=mysqli_fetch_assoc($result);

if($user && password_verify($password,$user['password'])){

$_SESSION['user_id']=$user['id'];
header("Location: add-product.php");

}else{
echo "Wrong credentials";
}
}
?>

<form method="POST">
<h2>Login</h2>

<input name="phone" placeholder="Phone">
<input type="password" name="password" placeholder="Password">

<button name="login">Login</button>
</form>
