<?php
include 'db.php';
$title=$_POST["title"];
$summary=$_POST["summary"];
$content=$_POST["content"];
$sql="insert into posts(title,summary,content)values('$title','$summary','$content')";
if($conn->query($sql)===TRUE){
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