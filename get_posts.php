<?php
include 'db.php';
$sql="select * from posts order by created_at desc";
$posts=[];
$result=$conn->query($sql);
while($row=$result->fetch_assoc()){
    $posts[]=$row;
}
echo json_encode($posts);
?>