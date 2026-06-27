<?php 
session_start();
include('administrator/includes/function.php');

if($_SERVER['REQUEST_METHOD']=='POST')
{
if($_POST['captcha']==$_POST['security'])
{
$sql="SELECT * FROM `gm_member` WHERE `userid`='".mysqli_real_escape_string($conn,trim($_POST['userid']))."' AND `password`='".base64_encode(mysqli_real_escape_string($conn,trim($_POST['password'])))."' AND `status`='A'";
$res=query($conn,$sql);
$num=numrows($res);
if($num>0)
{
$fetch=fetcharray($res);
$_SESSION['mid']=$fetch['id'];

redirect('member/dashboard.php');
}else{
redirect('login.php?e=1');
}
}else{
redirect('login.php?e=2');
}
}
?>