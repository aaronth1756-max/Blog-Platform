<?php
include 'db.php';
$id=$_GET['id'];
$sql="
select * from posts where id='$id'
";
$result=$conn->query($sql);
$post=$result->fetch_assoc();
echo json_encode($post);
?>