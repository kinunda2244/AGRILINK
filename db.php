<?php
$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "agrilink_sql"
);
if(!$conn){
    die("database connecttion failed");
}
?>