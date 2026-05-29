<?php
include 'db.php';
$id=$_POST['id'];
$sql="
delete from posts where id='$id';
";
$result=$conn->query($sql);
if($result===TRUE){
    echo json_encode([
        "success"=>true
    ]);
}
else{
    echo json_encode([
        "success"=>false
    ]);
}
?>