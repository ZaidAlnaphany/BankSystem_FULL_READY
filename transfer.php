<?php
session_start();
include "config/db.php";
if($_SERVER["REQUEST_METHOD"]=="POST"){
$from=$_POST['from']; $to=$_POST['to']; $amt=$_POST['amount'];
$conn->begin_transaction();
$stmt=$conn->prepare("SELECT balance FROM accounts WHERE id=?");
$stmt->bind_param("i",$from); $stmt->execute();
$res=$stmt->get_result();
$bal=$res->fetch_assoc()['balance'];
if($bal<$amt){
$_SESSION['msg']="رصيد غير كاف";
$conn->rollback();
}else{
$stmt=$conn->prepare("UPDATE accounts SET balance=balance-? WHERE id=?");
$stmt->bind_param("di",$amt,$from); $stmt->execute();
$stmt=$conn->prepare("UPDATE accounts SET balance=balance+? WHERE id=?");
$stmt->bind_param("di",$amt,$to); $stmt->execute();
$stmt=$conn->prepare("INSERT INTO transactions(from_account,to_account,amount,transaction_date)
VALUES(?,?,?,NOW())");
$stmt->bind_param("iid",$from,$to,$amt);
$stmt->execute();
$conn->commit();
$_SESSION['msg']="تم التحويل بنجاح";
}
header("Location: index.php"); exit;
}
