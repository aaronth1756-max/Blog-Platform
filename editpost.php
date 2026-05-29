<?php
include 'db.php';
$id=$_POST['id'];
$title=$_POST['title'];
$summary=$_POST['summary'];
$content=$_POST['content'];
$sql="
update posts set title='$title',summary='$summary',content='$content' where id='$id';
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
