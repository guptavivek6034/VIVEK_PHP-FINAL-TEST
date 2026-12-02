<?php

include 'db.php';

if(!isset($_SESSION['name'])){
    header("Location:login.php");
  
}

$id = $_POST['id'];

$sql = $conn->prepare("delete from user where menu=?");
$sql->bind_param('i',$id);

if($sql->execute()){
    header("Location:dashboard.php");
  
}else{
    echo "Error deleting data...";
}
?>
