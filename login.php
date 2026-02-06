<?php
header("Content-Type: application/json");
error_reporting(0);

include "db.php";

$roll = $_POST['roll'] ?? '';
$dob  = $_POST['dob'] ?? '';

if($roll=='' || $dob==''){
    echo json_encode([
        "status"=>"failed",
        "message"=>"Missing roll or dob"
    ]);
    exit;
}

$sql = "SELECT roll_no,name FROM students 
        WHERE roll_no='$roll' AND dob='$dob'";

$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result)>0){
    $row = mysqli_fetch_assoc($result);

    echo json_encode([
        "status"=>"success",
        "roll_no"=>$row['roll_no'],
        "name"=>$row['name']
    ]);
}else{
    echo json_encode([
        "status"=>"failed",
        "message"=>"Invalid Roll No or DOB"
    ]);
}
?>
