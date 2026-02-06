<?php
include "db.php";

$roll = $_GET['roll'] ?? '';

if(empty($roll)){
    echo json_encode([
        "status"=>"failed",
        "message"=>"Roll number missing"
    ]);
    exit;
}

$sql = "SELECT * FROM students WHERE roll_no='$roll'";
$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result)>0){
    $row = mysqli_fetch_assoc($result);

    echo json_encode([
        "status"=>"success",
        "data"=>$row
    ]);
}
else{
    echo json_encode([
        "status"=>"failed",
        "message"=>"Student not found"
    ]);
}
?>
