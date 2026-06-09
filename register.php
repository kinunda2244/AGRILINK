<?php
include 'db.php';

if(isset($_POST['register'])){

    $fullname = $_POST['fullname'];
    $phone = $_POST['phone'];
    $role = $_POST['role'];

    $password = password_hash(
        $_POST['password'],
        PASSWORD_DEFAULT
    );

    mysqli_query(
        $conn,
        "INSERT INTO users(fullname,phone,role,password)
        VALUES('$fullname','$phone','$role','$password')"
    );

    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<form method="POST">

<h2>Register</h2>

<input
type="text"
name="fullname"
placeholder="Full Name"
required>

<input
type="text"
name="phone"
placeholder="Phone"
required>

<select name="role">
<option value="farmer">Farmer</option>
<option value="buyer">Buyer</option>
</select>

<input
type="password"
name="password"
placeholder="Password"
required>

<button type="submit" name="register">
Register
</button>

</form>

</body>
</html>