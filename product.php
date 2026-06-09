<?php
include 'db.php';

$result=mysqli_query($conn,"SELECT * FROM products");

echo "<h2>Available Products</h2>";

while($row=mysqli_fetch_assoc($result)){
?>

<div class="card">

<h3><?php echo $row['name']; ?></h3>
<p>Quantity: <?php echo $row['quantity']; ?></p>
<p>Price: <?php echo $row['price']; ?></p>
<p>Location: <?php echo $row['location']; ?></p>

</div>

<?php } ?>
