<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id'])){
header("Location: login.php");
}

if(isset($_POST['save'])){

$user_id=$_SESSION['user_id'];

$name=$_POST['name'];
$quantity=$_POST['quantity'];
$price=$_POST['price'];
$location=$_POST['location'];

mysqli_query($conn,
"INSERT INTO products(user_id,name,quantity,price,location)
VALUES('$user_id','$name','$quantity','$price','$location')"
);

echo "Product added successfully";
}
?>

<form method="POST">
<h2>Add Product</h2>

<select name="name">
<option>Mahindi</option>
<option>Maharage</option>
<option>Karanga</option>
<option>korosho</korosho>
</select>

<input name="quantity" placeholder="Quantity">
<input name="price" placeholder="Price">
<input name="location" placeholder="Location">

<button name="save">Save</button>
</form>
