<?php
session_start();
include "config/db.php";
if($_SERVER["REQUEST_METHOD"]=="POST"){
$name=$_POST['name']; $bal=$_POST['balance'];
$stmt=$conn->prepare("INSERT INTO accounts(name,balance) VALUES(?,?)");
$stmt->bind_param("sd",$name,$bal);
$stmt->execute();
$_SESSION['msg']="تم إضافة الحساب";
header("Location: index.php"); exit;
}
?>